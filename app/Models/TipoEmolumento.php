<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoEmolumento extends Model
{
    use HasFactory;

    protected $table = 'tipos_emolumento';

    protected $fillable = [
        'codigo',
        'nome',
        'descricao',
        'permite_auto_servico_aluno',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'permite_auto_servico_aluno' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function precos(): HasMany
    {
        return $this->hasMany(TabelaPreco::class, 'tipo_emolumento_id');
    }

    public function cobrancas(): HasMany
    {
        return $this->hasMany(Cobranca::class, 'tipo_emolumento_id');
    }
}
