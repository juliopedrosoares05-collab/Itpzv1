<?php

namespace App\Http\Controllers\Acessos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Acessos\GuardarUtilizadorRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UtilizadorController extends Controller
{
    /**
     * Perfis internos geridos nesta área. Contas de aluno são criadas pela
     * confirmação do pré-registo e não são geridas aqui.
     *
     * @var list<string>
     */
    public const PERFIS_INTERNOS = [
        User::PERFIL_ADMINISTRADOR,
        User::PERFIL_DIRECAO,
        User::PERFIL_SECRETARIA,
        User::PERFIL_TESOURARIA,
        User::PERFIL_PROFESSOR,
    ];

    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->string('q'));
        $perfil = (string) $request->string('perfil');

        $utilizadores = User::query()
            ->with('roles')
            ->whereHas('roles', fn ($query) => $query->whereIn('name', self::PERFIS_INTERNOS))
            ->when($pesquisa !== '', function ($query) use ($pesquisa): void {
                $query->where(function ($q) use ($pesquisa): void {
                    $q->where('nome', 'like', "%{$pesquisa}%")
                        ->orWhere('utilizador', 'like', "%{$pesquisa}%")
                        ->orWhere('email', 'like', "%{$pesquisa}%");
                });
            })
            ->when(in_array($perfil, self::PERFIS_INTERNOS, true), function ($query) use ($perfil): void {
                $query->whereHas('roles', fn ($q) => $q->where('name', $perfil));
            })
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return view('acessos.utilizadores.index', [
            'utilizadores' => $utilizadores,
            'pesquisa' => $pesquisa,
            'perfil' => $perfil,
            'perfis' => $this->perfis(),
            'utilizadorActual' => $request->user(),
        ]);
    }

    public function create(): View
    {
        return view('acessos.utilizadores.create', [
            'perfis' => $this->perfis(),
            'user' => null,
        ]);
    }

    public function store(GuardarUtilizadorRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        $user = User::query()->create([
            'nome' => $dados['nome'],
            'utilizador' => $dados['utilizador'],
            'email' => $dados['email'] ?? null,
            'telefone' => $dados['telefone'] ?? null,
            'senha' => Hash::make($dados['senha']),
            'deve_alterar_senha' => true,
            'activo' => (bool) ($dados['activo'] ?? true),
        ]);

        $user->syncRoles([$dados['perfil']]);

        return redirect()->route('acessos.utilizadores.index')
            ->with('status', 'Utilizador criado com sucesso. Deve alterar a senha no primeiro acesso.');
    }

    public function edit(User $user): View
    {
        $this->garantirInterno($user);
        $user->load('roles');

        return view('acessos.utilizadores.edit', [
            'user' => $user,
            'perfis' => $this->perfis(),
        ]);
    }

    public function update(GuardarUtilizadorRequest $request, User $user): RedirectResponse
    {
        $this->garantirInterno($user);
        $dados = $request->validated();

        if ($request->user()->is($user) && $dados['perfil'] !== User::PERFIL_ADMINISTRADOR) {
            return back()
                ->withInput()
                ->withErrors(['perfil' => 'Não pode remover o seu próprio perfil de Administrador.']);
        }

        $user->fill([
            'nome' => $dados['nome'],
            'utilizador' => $dados['utilizador'],
            'email' => $dados['email'] ?? null,
            'telefone' => $dados['telefone'] ?? null,
            'activo' => (bool) ($dados['activo'] ?? false),
        ]);

        if (! empty($dados['senha'])) {
            $user->forceFill([
                'senha' => Hash::make($dados['senha']),
                'deve_alterar_senha' => true,
                'senha_alterada_em' => now(),
            ]);
        }

        $user->save();
        $user->syncRoles([$dados['perfil']]);

        return redirect()->route('acessos.utilizadores.index')
            ->with('status', 'Utilizador actualizado com sucesso.');
    }

    public function toggleEstado(Request $request, User $user): RedirectResponse
    {
        $this->garantirInterno($user);

        if ($request->user()->is($user)) {
            return back()->withErrors(['estado' => 'Não pode desactivar a sua própria conta.']);
        }

        $user->forceFill(['activo' => ! $user->activo])->save();

        return back()->with('status', $user->activo ? 'Utilizador activado.' : 'Utilizador desactivado.');
    }

    public function reporSenha(User $user): RedirectResponse
    {
        $this->garantirInterno($user);

        $senhaTemporaria = 'Mudar@'.random_int(100000, 999999);

        $user->forceFill([
            'senha' => Hash::make($senhaTemporaria),
            'deve_alterar_senha' => true,
            'senha_alterada_em' => now(),
        ])->save();

        return back()->with('status', "Senha reposta. Senha temporária: {$senhaTemporaria}");
    }

    private function garantirInterno(User $user): void
    {
        abort_unless($user->hasAnyRole(self::PERFIS_INTERNOS), 404);
    }

    /**
     * @return array<int, array{name:string,label:string}>
     */
    private function perfis(): array
    {
        $labels = [
            User::PERFIL_ADMINISTRADOR => 'Administrador do Sistema',
            User::PERFIL_DIRECAO => 'Direção',
            User::PERFIL_SECRETARIA => 'Secretaria Académica',
            User::PERFIL_TESOURARIA => 'Tesouraria',
            User::PERFIL_PROFESSOR => 'Professor',
        ];

        return Role::query()
            ->whereIn('name', self::PERFIS_INTERNOS)
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'name' => $role->name,
                'label' => $labels[$role->name] ?? ucfirst($role->name),
            ])->all();
    }
}
