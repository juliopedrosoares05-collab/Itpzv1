<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cobranca extends Model
{
    use HasFactory;

    public const ESTADO_PENDENTE = 'pendente';
    public const ESTADO_PAGA = 'paga';
    public const ESTADO_CANCELADA = 'cancelada';

    protected $table = 'cobrancas';

    protected $fillable = [
        'estudante_id',
        'matricula_id',
        'tipo_emolumento_id',
        'ano_lectivo_id',
        'periodo_referencia',
        'referencia',
        'descricao',
        'valor_centavos',
        'data_vencimento',
        'estado',
        'metodo_pagamento',
        'observacao',
        'pago_em',
        'registado_por',
        'confirmado_por',
    ];

    protected function casts(): array
    {
        return [
            'valor_centavos' => 'integer',
            'data_vencimento' => 'date',
            'pago_em' => 'datetime',
        ];
    }

    public function estudante(): BelongsTo
    {
        return $this->belongsTo(Estudante::class, 'estudante_id');
    }

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class, 'matricula_id');
    }

    public function tipoEmolumento(): BelongsTo
    {
        return $this->belongsTo(TipoEmolumento::class, 'tipo_emolumento_id');
    }

    public function anoLectivo(): BelongsTo
    {
        return $this->belongsTo(AnoLectivo::class, 'ano_lectivo_id');
    }

    public function registadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registado_por');
    }

    public function confirmadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmado_por');
    }

    public function recibo(): HasOne
    {
        return $this->hasOne(Recibo::class, 'cobranca_id');
    }

    public function valorFormatado(): string
    {
        return number_format($this->valor_centavos / 100, 2, ',', '.') . ' MZN';
    }
}
