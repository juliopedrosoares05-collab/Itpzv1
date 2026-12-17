<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Turma extends Model
{
    use HasFactory;

    protected $table = 'turmas';

    protected $fillable = [
        'ano_lectivo_id',
        'curso_id',
        'nivel_academico_id',
        'codigo',
        'nome',
        'turno',
        'capacidade',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'capacidade' => 'integer',
        ];
    }

    public function anoLectivo(): BelongsTo
    {
        return $this->belongsTo(AnoLectivo::class, 'ano_lectivo_id');
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function nivel(): BelongsTo
    {
        return $this->belongsTo(NivelAcademico::class, 'nivel_academico_id');
    }

    public function atribuicoes(): HasMany
    {
        return $this->hasMany(AtribuicaoDocente::class, 'turma_id');
    }
}
