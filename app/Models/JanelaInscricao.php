<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JanelaInscricao extends Model
{
    use HasFactory;

    protected $table = 'janelas_inscricao';

    protected $fillable = [
        'nome',
        'ano',
        'semestre',
        'inicio_em',
        'fim_em',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'inicio_em' => 'datetime',
            'fim_em' => 'datetime',
            'activo' => 'boolean',
            'ano' => 'integer',
            'semestre' => 'integer',
        ];
    }

    public function scopeAbertasAgora(Builder $query): Builder
    {
        $agora = now();

        return $query
            ->where('activo', true)
            ->where('inicio_em', '<=', $agora)
            ->where('fim_em', '>=', $agora);
    }

    public static function existeJanelaAberta(): bool
    {
        return static::query()->abertasAgora()->exists();
    }

    public function estaAberta(): bool
    {
        if (! $this->activo) {
            return false;
        }

        $agora = now();

        return $this->inicio_em?->lte($agora) && $this->fim_em?->gte($agora);
    }
}
