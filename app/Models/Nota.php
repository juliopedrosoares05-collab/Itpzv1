<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Nota extends Model implements Auditable
{
    use AuditableTrait;
    use HasFactory;

    protected $table = 'notas';

    protected $fillable = [
        'avaliacao_id',
        'matricula_id',
        'valor',
        'observacao',
        'lancado_por',
    ];

    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
        ];
    }

    public function avaliacao(): BelongsTo
    {
        return $this->belongsTo(Avaliacao::class, 'avaliacao_id');
    }

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class, 'matricula_id');
    }

    public function lancadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lancado_por');
    }
}
