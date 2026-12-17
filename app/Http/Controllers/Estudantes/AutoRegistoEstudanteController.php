<?php

namespace App\Http\Controllers\Estudantes;

use App\Http\Controllers\Controller;
use App\Models\Centro;
use App\Models\Curso;
use App\Models\PreRegistoEstudante;
use App\Models\Regime;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AutoRegistoEstudanteController extends Controller
{
    public function create(): View
    {
        return view('auth.novo-estudante', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot anti-spam: se preenchido, simula sucesso sem gravar.
        if ($request->filled('website')) {
            session([
                'pre_registo_codigo' => 'PRE-0000-000000',
                'pre_registo_nome' => '',
                'pre_registo_utilizador' => '',
            ]);
            return redirect()->route('novo-estudante.resultado');
        }

        $request->merge([
            'utilizador_consulta' => strtolower(trim((string) $request->input('utilizador_consulta', ''))),
        ]);
        $dados = $request->validate($this->rules(), $this->messages());

        $senha = $dados['senha'];
        unset($dados['website'], $dados['senha'], $dados['senha_confirmation']);

        $dados['utilizador_consulta'] = strtolower(trim($dados['utilizador_consulta']));

        $preRegisto = PreRegistoEstudante::query()->create([
            ...$dados,
            'codigo_protocolo' => $this->gerarProtocolo(),
            'senha_consulta_hash' => Hash::make($senha),
            'estado' => PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR,
        ]);

        session([
            'pre_registo_codigo' => $preRegisto->codigo_protocolo,
            'pre_registo_nome' => $preRegisto->nome_completo,
            'pre_registo_utilizador' => $preRegisto->utilizador_consulta,
        ]);

        return redirect()->route('novo-estudante.resultado');
    }

    public function resultado(): View|RedirectResponse
    {
        $codigo = session('pre_registo_codigo');
        if (! $codigo) {
            return redirect()->route('login');
        }

        return view('auth.novo-estudante-resultado', [
            'codigo' => $codigo,
            'nome' => (string) session('pre_registo_nome', ''),
            'utilizador' => (string) session('pre_registo_utilizador', ''),
        ]);
    }

    public function consultaForm(): View
    {
        $codigoSessao = session('pre_registo_consulta_autorizado');
        if ($codigoSessao) {
            $preRegisto = PreRegistoEstudante::query()->with('curso')->where('codigo_protocolo', $codigoSessao)->first();
            if ($preRegisto && $preRegisto->podeConsultar()) {
                return view('auth.consulta-pre-registo', [
                    'preRegisto' => $preRegisto,
                    'utilizador_consulta' => $preRegisto->utilizador_consulta,
                    ...$this->formOptions(),
                ]);
            }
            session()->forget('pre_registo_consulta_autorizado');
        }

        return view('auth.consulta-pre-registo');
    }

    public function consultar(Request $request): View
    {
        $validado = $request->validate([
            'utilizador_consulta' => ['required', 'string', 'max:60'],
            'senha' => ['required', 'string', 'max:100'],
        ], [
            'utilizador_consulta.required' => 'Indique o utilizador.',
            'senha.required' => 'Indique a palavra-passe.',
        ]);

        $utilizador = strtolower(trim($validado['utilizador_consulta']));
        $preRegisto = PreRegistoEstudante::query()
            ->with('curso')
            ->where('utilizador_consulta', $utilizador)
            ->first();

        $falhou = ! $preRegisto || ! $preRegisto->senha_consulta_hash || ! Hash::check($validado['senha'], $preRegisto->senha_consulta_hash);

        if ($falhou) {
            return view('auth.consulta-pre-registo', [
                'erroConsulta' => 'Utilizador ou palavra-passe incorrectos.',
                'utilizador_consulta' => $utilizador,
            ]);
        }

        if (! $preRegisto->podeConsultar()) {
            return view('auth.consulta-pre-registo', [
                'erroConsulta' => 'Este pré-registo já não está disponível para consulta. Contacte a Secretaria do ITPZ.',
                'utilizador_consulta' => $utilizador,
            ]);
        }

        session(['pre_registo_consulta_autorizado' => $preRegisto->codigo_protocolo]);

        return view('auth.consulta-pre-registo', [
            'preRegisto' => $preRegisto,
            'utilizador_consulta' => $utilizador,
            ...$this->formOptions(),
        ]);
    }

    public function actualizar(Request $request): View|RedirectResponse
    {
        $codigoSessao = session('pre_registo_consulta_autorizado');
        $codigo = strtoupper(trim((string) $request->input('codigo_protocolo', '')));

        if (! $codigoSessao || $codigo === '' || ! hash_equals($codigoSessao, $codigo)) {
            return redirect()->route('pre-registo.consulta')->withErrors(['utilizador_consulta' => 'Sessão de consulta inválida. Entre novamente.']);
        }

        $preRegisto = PreRegistoEstudante::query()->where('codigo_protocolo', $codigo)->first();
        if (! $preRegisto || ! $preRegisto->podeConsultar()) {
            return redirect()->route('pre-registo.consulta');
        }

        $request->merge([
            'utilizador_consulta' => strtolower(trim((string) $request->input('utilizador_consulta', ''))),
        ]);

        $regimes = Regime::query()->where('activo', true)->pluck('nome')->all();
        $centros = Centro::query()->where('activo', true)->pluck('nome')->all();

        $dados = $request->validate([
            'nome_completo' => ['required', 'string', 'max:150'],
            'data_nascimento' => ['nullable', 'date', 'before:today'],
            'sexo' => ['nullable', Rule::in(['M', 'F'])],
            'tipo_documento' => ['nullable', Rule::in(['BI', 'DIRE', 'Carta de condução'])],
            'numero_documento' => ['nullable', 'string', 'max:40'],
            'telefone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9\\s]{9,15}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'morada' => ['nullable', 'string', 'max:255'],
            'curso_id' => ['required', 'integer', 'exists:cursos,id'],
            'regime' => ['nullable', 'string', 'max:50', Rule::in($regimes ?: ['Laboral', 'Pós-laboral', 'Regular'])],
            'centro' => ['nullable', 'string', 'max:100', Rule::in($centros ?: ['Mocuba'])],
            'utilizador_consulta' => ['required', 'string', 'min:4', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/', Rule::unique('pre_registos_estudantes', 'utilizador_consulta')->ignore($preRegisto->id)],
            'senha' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'senha_confirmation' => ['nullable', 'string'],
        ], $this->messages());

        $senha = $dados['senha'] ?? null;
        unset($dados['senha'], $dados['senha_confirmation']);

        if ($senha) {
            $dados['senha_consulta_hash'] = Hash::make($senha);
        }

        $preRegisto->update($dados);
        $preRegisto->refresh()->load('curso');

        return view('auth.consulta-pre-registo', [
            'preRegisto' => $preRegisto,
            'utilizador_consulta' => $preRegisto->utilizador_consulta,
            'status' => 'Dados actualizados com sucesso.',
            ...$this->formOptions(),
        ]);
    }

    public function sairConsulta(): RedirectResponse
    {
        session()->forget('pre_registo_consulta_autorizado');
        return redirect()->route('login');
    }

    public function fichaResultado(): View|RedirectResponse
    {
        $codigo = session('pre_registo_codigo');
        if (! $codigo) {
            return redirect()->route('login');
        }

        $preRegisto = PreRegistoEstudante::query()
            ->with('curso')
            ->where('codigo_protocolo', $codigo)
            ->first();

        if (! $preRegisto) {
            return redirect()->route('login');
        }

        return view('auth.ficha-pre-registo', [
            'preRegisto' => $preRegisto,
            'downloadUrl' => route('novo-estudante.ficha.descarregar'),
        ]);
    }

    public function fichaResultadoDownload(): Response|RedirectResponse
    {
        $codigo = session('pre_registo_codigo');
        if (! $codigo) {
            return redirect()->route('login');
        }

        $preRegisto = PreRegistoEstudante::query()->with('curso')->where('codigo_protocolo', $codigo)->first();
        if (! $preRegisto) {
            return redirect()->route('login');
        }

        return $this->descarregarFichaPdf($preRegisto);
    }

    public function fichaConsulta(Request $request): View|RedirectResponse
    {
        $codigoSessao = session('pre_registo_consulta_autorizado');
        $codigo = strtoupper(trim((string) $request->input('codigo_protocolo', '')));

        if ($codigoSessao && $codigo !== '' && hash_equals($codigoSessao, $codigo)) {
            $preRegisto = PreRegistoEstudante::query()->with('curso')->where('codigo_protocolo', $codigo)->first();
            if ($preRegisto && $preRegisto->podeConsultar()) {
                return view('auth.ficha-pre-registo', [
                    'preRegisto' => $preRegisto,
                    'downloadUrl' => route('pre-registo.ficha.descarregar'),
                ]);
            }
        }

        $validado = $request->validate([
            'utilizador_consulta' => ['required', 'string', 'max:60'],
            'senha' => ['required', 'string', 'max:100'],
        ]);

        $utilizador = strtolower(trim($validado['utilizador_consulta']));
        $preRegisto = PreRegistoEstudante::query()
            ->with('curso')
            ->where('utilizador_consulta', $utilizador)
            ->first();

        $falhou = ! $preRegisto || ! $preRegisto->senha_consulta_hash || ! Hash::check($validado['senha'], $preRegisto->senha_consulta_hash);
        if ($falhou || ! $preRegisto->podeConsultar()) {
            return redirect()->route('pre-registo.consulta');
        }

        session(['pre_registo_consulta_autorizado' => $preRegisto->codigo_protocolo]);

        return view('auth.ficha-pre-registo', [
            'preRegisto' => $preRegisto,
            'downloadUrl' => route('pre-registo.ficha.descarregar'),
        ]);
    }

    public function fichaConsultaDownload(): Response|RedirectResponse
    {
        $codigoSessao = session('pre_registo_consulta_autorizado');
        if (! $codigoSessao) {
            return redirect()->route('pre-registo.consulta');
        }

        $preRegisto = PreRegistoEstudante::query()->with('curso')->where('codigo_protocolo', $codigoSessao)->first();
        if (! $preRegisto || ! $preRegisto->podeConsultar()) {
            return redirect()->route('pre-registo.consulta');
        }

        return $this->descarregarFichaPdf($preRegisto);
    }

    private function descarregarFichaPdf(PreRegistoEstudante $preRegisto): Response
    {
        $pdf = Pdf::loadView('auth.ficha-pre-registo-pdf', [
            'preRegisto' => $preRegisto,
        ])->setPaper('a4');

        $nome = 'pre-inscricao-' . $preRegisto->codigo_protocolo . '.pdf';

        return $pdf->download($nome);
    }

    private function formOptions(): array
    {
        return [
            'cursos' => Curso::query()->where('activo', true)->orderBy('nome')->get(),
            'regimes' => Regime::query()->where('activo', true)->orderBy('nome')->pluck('nome'),
            'centros' => Centro::query()->where('activo', true)->orderBy('nome')->pluck('nome'),
        ];
    }

    private function rules(): array
    {
        $regimes = Regime::query()->where('activo', true)->pluck('nome')->all();
        $centros = Centro::query()->where('activo', true)->pluck('nome')->all();

        return [
            'nome_completo' => ['required', 'string', 'max:150'],
            'data_nascimento' => ['nullable', 'date', 'before:today'],
            'sexo' => ['nullable', Rule::in(['M', 'F'])],
            'tipo_documento' => ['nullable', Rule::in(['BI', 'DIRE', 'Carta de condução'])],
            'numero_documento' => ['nullable', 'string', 'max:40'],
            'telefone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9\\s]{9,15}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'morada' => ['nullable', 'string', 'max:255'],
            'curso_id' => ['required', 'integer', 'exists:cursos,id'],
            'regime' => ['nullable', 'string', 'max:50', Rule::in($regimes ?: ['Laboral', 'Pós-laboral', 'Regular'])],
            'centro' => ['nullable', 'string', 'max:100', Rule::in($centros ?: ['Mocuba'])],
            'utilizador_consulta' => ['required', 'string', 'min:4', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:pre_registos_estudantes,utilizador_consulta'],
            'senha' => ['required', 'string', 'confirmed', Password::min(8)],
            'senha_confirmation' => ['required', 'string'],
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    private function messages(): array
    {
        return [
            'nome_completo.required' => 'Indique o nome completo.',
            'nome_completo.max' => 'O nome completo não deve exceder 150 caracteres.',
            'data_nascimento.before' => 'Indique uma data de nascimento válida.',
            'sexo.in' => 'Seleccione uma opção válida para o sexo.',
            'tipo_documento.in' => 'Seleccione um tipo de documento válido.',
            'telefone.regex' => 'Indique um número de telefone válido (ex.: 84 123 4567).',
            'email.email' => 'Indique um endereço de email válido.',
            'curso_id.required' => 'Seleccione o curso.',
            'curso_id.exists' => 'Seleccione um curso válido.',
            'regime.in' => 'Seleccione um regime válido.',
            'centro.in' => 'Seleccione um centro válido.',
            'utilizador_consulta.required' => 'Escolha um utilizador para acesso.',
            'utilizador_consulta.min' => 'O utilizador deve ter pelo menos 4 caracteres.',
            'utilizador_consulta.max' => 'O utilizador não deve exceder 60 caracteres.',
            'utilizador_consulta.regex' => 'O utilizador deve conter apenas letras, números, ponto, traço ou underscore.',
            'utilizador_consulta.unique' => 'Este utilizador já está em uso. Escolha outro.',
            'senha.required' => 'Defina uma palavra-passe.',
            'senha.confirmed' => 'A confirmação da palavra-passe não corresponde.',
            'senha.min' => 'A palavra-passe deve ter pelo menos 8 caracteres.',
            'senha_confirmation.required' => 'Confirme a palavra-passe.',
        ];
    }

    private function gerarProtocolo(): string
    {
        $ano = now()->format('Y');
        for ($i = 0; $i < 20; $i++) {
            $numero = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $codigo = "PRE-{$ano}-{$numero}";
            if (! PreRegistoEstudante::query()->where('codigo_protocolo', $codigo)->exists()) {
                return $codigo;
            }
        }

        return 'PRE-' . $ano . '-' . now()->format('His') . random_int(10, 99);
    }
}
