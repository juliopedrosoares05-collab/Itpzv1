<?php

namespace App\Http\Controllers\Inscricoes;

use App\Http\Controllers\Controller;
use App\Inscricoes\NumeroMatriculaGerador;
use App\Models\AnoLectivo;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\NivelAcademico;
use App\Models\Turma;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MatriculaController extends Controller
{
    public function index(Request $request): View
    {
        $matriculas = Matricula::query()
            ->with(['estudante', 'anoLectivo', 'curso', 'nivel', 'turma'])
            ->when($request->filled('ano_lectivo_id'), fn ($q) => $q->where('ano_lectivo_id', $request->integer('ano_lectivo_id')))
            ->when($request->filled('curso_id'), fn ($q) => $q->where('curso_id', $request->integer('curso_id')))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->string('estado')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $termo = trim((string) $request->query('q'));
                $q->whereHas('estudante', function ($qe) use ($termo) {
                    $qe->where('nome_completo', 'like', "%{$termo}%")
                        ->orWhere('numero_estudante', 'like', "%{$termo}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('inscricoes.matriculas.index', [
            'matriculas' => $matriculas,
            'anos' => AnoLectivo::query()->orderByDesc('nome')->get(),
            'cursos' => Curso::query()->orderBy('nome')->get(),
        ]);
    }

    public function create(): View
    {
        return view('inscricoes.matriculas.create', $this->opcoesForm());
    }

    public function store(Request $request, NumeroMatriculaGerador $gerador): RedirectResponse
    {
        $dados = $this->validar($request);

        $matricula = DB::transaction(function () use ($dados, $request, $gerador) {
            $existe = Matricula::query()
                ->where('estudante_id', $dados['estudante_id'])
                ->where('ano_lectivo_id', $dados['ano_lectivo_id'])
                ->lockForUpdate()
                ->exists();
            if ($existe) {
                throw ValidationException::withMessages(['estudante_id' => 'Este estudante já tem matrícula neste ano lectivo.']);
            }

            $ano = AnoLectivo::query()->findOrFail($dados['ano_lectivo_id']);
            $dados['numero_matricula'] = $gerador->gerar($ano);
            $dados['registado_por'] = $request->user()->id;
            $dados['estado'] = Matricula::ESTADO_MATRICULADO;

            return Matricula::query()->create($dados);
        });

        return redirect()->route('matriculas.show', $matricula)->with('status', "Matrícula registada com sucesso. Nº: {$matricula->numero_matricula}.");
    }

    public function show(Matricula $matricula): View
    {
        $matricula->load(['estudante.curso', 'anoLectivo', 'curso', 'nivel', 'turma', 'registadoPor']);
        return view('inscricoes.matriculas.show', compact('matricula'));
    }

    public function edit(Matricula $matricula): View
    {
        $matricula->load(['estudante', 'anoLectivo']);
        return view('inscricoes.matriculas.edit', array_merge(['matricula' => $matricula], $this->opcoesForm()));
    }

    public function update(Request $request, Matricula $matricula): RedirectResponse
    {
        $dados = $this->validar($request, $matricula, permitirEstudanteAno: false);
        $matricula->update($dados);
        return redirect()->route('matriculas.show', $matricula)->with('status', 'Matrícula actualizada com sucesso.');
    }

    public function alterarEstado(Request $request, Matricula $matricula): RedirectResponse
    {
        $dados = $request->validate([
            'estado' => ['required', 'string', Rule::in([Matricula::ESTADO_MATRICULADO, Matricula::ESTADO_ANULADA, Matricula::ESTADO_CONCLUIDA])],
        ]);
        $matricula->update(['estado' => $dados['estado']]);
        return back()->with('status', 'Estado da matrícula actualizado.');
    }

    private function opcoesForm(): array
    {
        return [
            'estudantes' => Estudante::query()->where('activo', true)->orderBy('nome_completo')->get(),
            'anos' => AnoLectivo::query()->where('activo', true)->orderByDesc('nome')->get(),
            'cursos' => Curso::query()->where('activo', true)->orderBy('nome')->get(),
            'niveis' => NivelAcademico::query()->with('curso')->where('activo', true)->orderBy('curso_id')->orderBy('ordem')->get(),
            'turmas' => Turma::query()->with(['curso', 'nivel', 'anoLectivo'])->where('activo', true)->orderByDesc('ano_lectivo_id')->orderBy('nome')->get(),
        ];
    }

    private function validar(Request $request, ?Matricula $matricula = null, bool $permitirEstudanteAno = true): array
    {
        $regras = [
            'curso_id' => ['required', 'integer', Rule::exists('cursos', 'id')],
            'nivel_academico_id' => ['required', 'integer', Rule::exists('niveis_academicos', 'id')],
            'turma_id' => ['nullable', 'integer', Rule::exists('turmas', 'id')],
            'data_matricula' => ['required', 'date'],
            'observacoes' => ['nullable', 'string', 'max:500'],
        ];
        if ($permitirEstudanteAno) {
            $regras['estudante_id'] = ['required', 'integer', Rule::exists('estudantes', 'id')];
            $regras['ano_lectivo_id'] = ['required', 'integer', Rule::exists('anos_lectivos', 'id')];
        }

        $dados = $request->validate($regras, [
            'estudante_id.required' => 'Seleccione o estudante.',
            'ano_lectivo_id.required' => 'Seleccione o ano lectivo.',
            'curso_id.required' => 'Seleccione o curso.',
            'nivel_academico_id.required' => 'Seleccione o nível/classe.',
            'data_matricula.required' => 'Indique a data da matrícula.',
        ]);

        $nivel = NivelAcademico::query()->find($dados['nivel_academico_id']);
        if (! $nivel || (int) $nivel->curso_id !== (int) $dados['curso_id']) {
            throw ValidationException::withMessages(['nivel_academico_id' => 'O nível seleccionado não pertence ao curso indicado.']);
        }

        if (! empty($dados['turma_id'])) {
            $turma = Turma::query()->find($dados['turma_id']);
            $anoId = $permitirEstudanteAno ? (int) $dados['ano_lectivo_id'] : (int) $matricula->ano_lectivo_id;
            if (! $turma || (int) $turma->curso_id !== (int) $dados['curso_id'] || (int) $turma->nivel_academico_id !== (int) $dados['nivel_academico_id'] || (int) $turma->ano_lectivo_id !== $anoId) {
                throw ValidationException::withMessages(['turma_id' => 'A turma seleccionada não corresponde ao ano lectivo/curso/nível da matrícula.']);
            }
        }

        return $dados;
    }
}
