<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Matricula extends Model
{
    use HasFactory;

    public const ESTADO_MATRICULADO = 'matriculado';
    public const ESTADO_ANULADA = 'anulada';
    public const ESTADO_CONCLUIDA = 'concluida';

    protected $table = 'matriculas';

    protected $fillable = [
        'estudante_id',
        'ano_lectivo_id',
        'curso_id',
        'nivel_academico_id',
        'turma_id',
        'numero_matricula',
        'data_matricula',
        'estado',
        'observacoes',
        'registado_por',
    ];

    protected function casts(): array
    {
        return [
            'data_matricula' => 'date',
        ];
    }

    public function estudante(): BelongsTo
    {
        return $this->belongsTo(Estudante::class, 'estudante_id');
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

    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turma::class, 'turma_id');
    }

    public function registadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registado_por');
    }
}
