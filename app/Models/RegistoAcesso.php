<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistoAcesso extends Model
{
    public const ACAO_LOGIN_SUCESSO = 'login_sucesso';

    public const ACAO_LOGIN_FALHA = 'login_falha';

    public const ACAO_LOGOUT = 'logout';

    public const ACAO_2FA_ENVIADO = '2fa_enviado';

    public const ACAO_2FA_FALHA = '2fa_falha';

    public const ACAO_2FA_REENVIADO = '2fa_reenviado';

    public const ACAO_PERFIL_ALTERADO = 'perfil_alterado';

    /** @var array<string, string> */
    public const ACOES = [
        self::ACAO_LOGIN_SUCESSO => 'Início de sessão',
        self::ACAO_LOGIN_FALHA => 'Falha de início de sessão',
        self::ACAO_LOGOUT => 'Fim de sessão',
        self::ACAO_2FA_ENVIADO => 'Código 2FA enviado',
        self::ACAO_2FA_FALHA => 'Código 2FA inválido',
        self::ACAO_2FA_REENVIADO => 'Código 2FA reenviado',
        self::ACAO_PERFIL_ALTERADO => 'Perfil actualizado',
    ];

    public $timestamps = false;

    protected $table = 'registos_acesso';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'utilizador_id',
        'utilizador_nome',
        'acao',
        'ip',
        'agente_utilizador',
        'criado_em',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'criado_em' => 'datetime',
        ];
    }

    public function utilizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilizador_id');
    }

    public function acaoLabel(): string
    {
        return self::ACOES[$this->acao] ?? ucfirst(str_replace('_', ' ', $this->acao));
    }

    public static function registar(?User $user, string $acao, ?string $ip, ?string $agente, ?string $nome = null): void
    {
        static::query()->create([
            'utilizador_id' => $user?->id,
            'utilizador_nome' => $nome ?? $user?->nome,
            'acao' => $acao,
            'ip' => $ip,
            'agente_utilizador' => $agente ? mb_substr($agente, 0, 1023) : null,
            'criado_em' => now(),
        ]);
    }
}
