<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnoLectivo extends Model
{
    use HasFactory;

    protected $table = 'anos_lectivos';

    protected $fillable = [
        'nome',
        'data_inicio',
        'data_fim',
        'actual',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
            'actual' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function periodos(): HasMany
    {
        return $this->hasMany(PeriodoAcademico::class, 'ano_lectivo_id')->orderBy('ordem')->orderBy('id');
    }
}
