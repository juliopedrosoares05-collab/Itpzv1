<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recibo extends Model
{
    use HasFactory;

    protected $table = 'recibos';

    protected $fillable = [
        'cobranca_id',
        'numero_recibo',
        'emitido_em',
        'emitido_por',
        'valor_centavos',
        'observacao',
    ];

    protected function casts(): array
    {
        return [
            'emitido_em' => 'datetime',
            'valor_centavos' => 'integer',
        ];
    }

    public function cobranca(): BelongsTo
    {
        return $this->belongsTo(Cobranca::class, 'cobranca_id');
    }

    public function emitidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'emitido_por');
    }

    public function valorFormatado(): string
    {
        return number_format($this->valor_centavos / 100, 2, ',', '.') . ' MZN';
    }
}
