<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Avaliacao extends Model implements Auditable
{
    use AuditableTrait;
    use HasFactory;

    /**
     * Colunas fixas da matriz de avaliações.
     *
     * @var array<string, string>
     */
    public const SLOTS = [
        'teste_1' => 'Teste 1',
        'teste_2' => 'Teste 2',
        'teste_3' => 'Teste 3',
        'trabalho_1' => 'Trabalho 1',
        'trabalho_2' => 'Trabalho 2',
        'trabalho_3' => 'Trabalho 3',
    ];

    /**
     * Avaliação de recuperação: só é considerada quando a média de frequência é inferior a 10.
     */
    public const EXAME = 'Exame';

    protected $table = 'avaliacoes';

    protected $fillable = [
        'turma_id',
        'disciplina_id',
        'periodo_academico_id',
        'nome',
        'peso',
        'data_avaliacao',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'data_avaliacao' => 'date',
            'activo' => 'boolean',
            'peso' => 'decimal:2',
        ];
    }

    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turma::class, 'turma_id');
    }

    public function disciplina(): BelongsTo
    {
        return $this->belongsTo(Disciplina::class, 'disciplina_id');
    }

    public function periodoAcademico(): BelongsTo
    {
        return $this->belongsTo(PeriodoAcademico::class, 'periodo_academico_id');
    }

    public function notas(): HasMany
    {
        return $this->hasMany(Nota::class, 'avaliacao_id');
    }
}
