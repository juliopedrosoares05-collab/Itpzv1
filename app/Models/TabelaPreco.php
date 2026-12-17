<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TabelaPreco extends Model
{
    use HasFactory;

    protected $table = 'tabelas_precos';

    protected $fillable = [
        'tipo_emolumento_id',
        'curso_id',
        'ano_lectivo_id',
        'valor_centavos',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'valor_centavos' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function tipoEmolumento(): BelongsTo
    {
        return $this->belongsTo(TipoEmolumento::class, 'tipo_emolumento_id');
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function anoLectivo(): BelongsTo
    {
        return $this->belongsTo(AnoLectivo::class, 'ano_lectivo_id');
    }

    public function valorFormatado(): string
    {
        return number_format($this->valor_centavos / 100, 2, ',', '.') . ' MZN';
    }
}
