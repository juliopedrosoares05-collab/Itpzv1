<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Estudante extends Model implements Auditable
{
    use AuditableTrait;
    use HasFactory;

    protected $table = 'estudantes';

    protected $fillable = [
        'numero_estudante',
        'nome_completo',
        'sexo',
        'data_nascimento',
        'naturalidade',
        'provincia',
        'distrito',
        'bi_numero',
        'nuit',
        'telefone',
        'email',
        'morada',
        'nome_pai',
        'nome_mae',
        'curso_id',
        'ano_ingresso',
        'regime',
        'centro',
        'turno',
        'estado_civil',
        'observacoes',
        'activo',
        'utilizador_id',
        'registado_por',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'ano_ingresso' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function utilizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilizador_id');
    }

    public function registadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registado_por');
    }
}
