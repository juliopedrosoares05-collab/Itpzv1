<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Disciplina extends Model
{
    use HasFactory;

    protected $table = 'disciplinas';

    protected $fillable = [
        'codigo',
        'nome',
        'carga_horaria',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'carga_horaria' => 'integer',
        ];
    }

    public function planoCurricularItens(): HasMany
    {
        return $this->hasMany(PlanoCurricularItem::class, 'disciplina_id');
    }
}
