<?php

namespace App\Http\Controllers\Estudantes;

use App\Estudantes\NumeroEstudanteGerador;
use App\Http\Controllers\Controller;
use App\Http\Requests\Estudantes\GuardarEstudanteRequest;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EstudanteController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q', ''));
        $cursoId = $request->query('curso_id');
        $estado = $request->query('estado');

        $estudantes = Estudante::query()
            ->with('curso')
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where(function ($q) use ($pesquisa) {
                    $q->where('nome_completo', 'like', "%{$pesquisa}%")
                        ->orWhere('numero_estudante', 'like', "%{$pesquisa}%")
                        ->orWhere('bi_numero', 'like', "%{$pesquisa}%");
                });
            })
            ->when($cursoId, fn ($q) => $q->where('curso_id', $cursoId))
            ->when($estado === 'activo', fn ($q) => $q->where('activo', true))
            ->when($estado === 'inactivo', fn ($q) => $q->where('activo', false))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('estudantes.index', [
            'estudantes' => $estudantes,
            'cursos' => Curso::query()->where('activo', true)->orderBy('nome')->get(),
            'pesquisa' => $pesquisa,
            'cursoId' => $cursoId,
            'estado' => $estado,
        ]);
    }

    public function create(): View
    {
        return view('estudantes.create', [
            'cursos' => Curso::query()->where('activo', true)->orderBy('nome')->get(),
        ]);
    }

    public function store(GuardarEstudanteRequest $request, NumeroEstudanteGerador $gerador): RedirectResponse
    {
        $dados = $request->validated();

        $resultado = DB::transaction(function () use ($dados, $request, $gerador) {
            $numero = $gerador->gerar((int) $dados['curso_id'], (int) $dados['ano_ingresso']);

            $user = User::query()->create([
                'nome' => $dados['nome_completo'],
                'utilizador' => $numero,
                'email' => $dados['email'] ?? null,
                'telefone' => $dados['telefone'] ?? null,
                'senha' => Hash::make($dados['senha'] ?? 'Estudante@123'),
                'deve_alterar_senha' => true,
                'activo' => true,
            ]);
            $user->syncRoles([User::PERFIL_ALUNO]);

            $estudante = Estudante::query()->create([
                ...collect($dados)->except(['senha', 'senha_confirmation'])->all(),
                'numero_estudante' => $numero,
                'activo' => true,
                'utilizador_id' => $user->id,
                'registado_por' => $request->user()->id,
            ]);

            return $estudante;
        });

        return redirect()
            ->route('estudantes.show', $resultado)
            ->with('status', "Estudante registado com sucesso. Nº: {$resultado->numero_estudante}. Senha inicial: " . ($dados['senha'] ?? 'Estudante@123') . " (deve alterar no primeiro acesso).");
    }

    public function show(Estudante $estudante): View
    {
        $estudante->load('curso', 'utilizador', 'registadoPor');

        return view('estudantes.show', compact('estudante'));
    }

    public function edit(Estudante $estudante): View
    {
        return view('estudantes.edit', [
            'estudante' => $estudante,
            'cursos' => Curso::query()->where('activo', true)->orderBy('nome')->get(),
        ]);
    }

    public function update(GuardarEstudanteRequest $request, Estudante $estudante): RedirectResponse
    {
        $dados = $request->validated();

        DB::transaction(function () use ($dados, $estudante) {
            $estudante->fill(collect($dados)->except(['senha', 'senha_confirmation', 'curso_id', 'ano_ingresso'])->all());
            // curso/ano não mudam o número já gerado; permitir mudança de curso? melhor bloquear para manter consistência do prefixo
            $estudante->save();

            if ($estudante->utilizador) {
                $estudante->utilizador->forceFill([
                    'nome' => $estudante->nome_completo,
                    'email' => $estudante->email,
                    'telefone' => $estudante->telefone,
                ])->save();
            }
        });

        return redirect()
            ->route('estudantes.show', $estudante)
            ->with('status', 'Dados do estudante actualizados com sucesso.');
    }

    public function toggleEstado(Estudante $estudante): RedirectResponse
    {
        DB::transaction(function () use ($estudante) {
            $novoEstado = ! $estudante->activo;
            $estudante->forceFill(['activo' => $novoEstado])->save();

            if ($estudante->utilizador) {
                $estudante->utilizador->forceFill(['activo' => $novoEstado])->save();
            }
        });

        $mensagem = $estudante->activo
            ? 'Estudante activado com sucesso.'
            : 'Estudante desactivado com sucesso.';

        return back()->with('status', $mensagem);
    }
}
