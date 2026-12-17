<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodigoDoisFactor extends Model
{
    protected $table = 'codigos_dois_factores';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'utilizador_id',
        'codigo_hash',
        'destino',
        'expira_em',
        'confirmado_em',
        'tentativas',
        'reenviado_em',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expira_em' => 'datetime',
            'confirmado_em' => 'datetime',
            'reenviado_em' => 'datetime',
            'tentativas' => 'integer',
        ];
    }

    public function utilizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilizador_id');
    }

    public function expirado(): bool
    {
        return $this->expira_em?->isPast() ?? true;
    }

    public function confirmado(): bool
    {
        return $this->confirmado_em !== null;
    }
}
