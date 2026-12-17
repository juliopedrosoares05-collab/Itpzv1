<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements Auditable
{
    use AuditableTrait;

    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use HasRoles;
    use Notifiable;
    use SoftDeletes;

    public const PERFIL_ADMINISTRADOR = 'administrador';

    public const PERFIL_DIRECAO = 'direcao';

    public const PERFIL_SECRETARIA = 'secretaria';

    public const PERFIL_TESOURARIA = 'tesouraria';

    public const PERFIL_PROFESSOR = 'professor';

    public const PERFIL_ALUNO = 'aluno';

    protected $table = 'utilizadores';

    public const CREATED_AT = 'criado_em';

    public const UPDATED_AT = 'actualizado_em';

    public const DELETED_AT = 'apagado_em';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'utilizador',
        'email',
        'telefone',
        'senha',
        'deve_alterar_senha',
        'senha_alterada_em',
        'activo',
        'ultimo_acesso_em',
        'termos_aceites_em',
    ];

    /**
     * @var list<string>
     */
    protected $auditExclude = [
        'senha',
        'token_lembrar',
        'remember_token',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'senha',
        'token_lembrar',
    ];

    public function getRememberTokenName(): string
    {
        return 'token_lembrar';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
            'deve_alterar_senha' => 'boolean',
            'activo' => 'boolean',
            'ultimo_acesso_em' => 'datetime',
            'termos_aceites_em' => 'datetime',
            'senha_alterada_em' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->senha;
    }

    public function isAluno(): bool
    {
        return $this->hasRole(self::PERFIL_ALUNO);
    }

    public function mustChangePassword(): bool
    {
        return (bool) $this->deve_alterar_senha;
    }

    public function perfilActual(): ?string
    {
        return $this->roles->first()?->name;
    }

    public function estudante(): HasOne
    {
        return $this->hasOne(Estudante::class, 'utilizador_id');
    }

    public function perfilLabel(): string
    {
        return match ($this->perfilActual()) {
            self::PERFIL_ADMINISTRADOR => 'Administrador do Sistema',
            self::PERFIL_DIRECAO => 'Direção',
            self::PERFIL_SECRETARIA => 'Secretaria Académica',
            self::PERFIL_TESOURARIA => 'Tesouraria',
            self::PERFIL_PROFESSOR => 'Professor',
            self::PERFIL_ALUNO => 'Aluno',
            default => 'Utilizador',
        };
    }

    public function requerDoisFactores(): bool
    {
        if (! config('acessos.dois_factores_activo', false)) {
            return false;
        }

        return $this->hasAnyRole([
            self::PERFIL_ADMINISTRADOR,
            self::PERFIL_DIRECAO,
            self::PERFIL_SECRETARIA,
            self::PERFIL_TESOURARIA,
            self::PERFIL_PROFESSOR,
        ]);
    }

    public function codigosDoisFactores(): HasMany
    {
        return $this->hasMany(CodigoDoisFactor::class, 'utilizador_id');
    }

    public function registosAcesso(): HasMany
    {
        return $this->hasMany(RegistoAcesso::class, 'utilizador_id');
    }
}
