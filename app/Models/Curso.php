<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curso extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'codigo',
        'nome',
        'prefixo_matricula',
        'duracao_anos',
        'descricao',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'duracao_anos' => 'integer',
        ];
    }

    public function estudantes(): HasMany
    {
        return $this->hasMany(Estudante::class, 'curso_id');
    }

    public function niveis(): HasMany
    {
        return $this->hasMany(NivelAcademico::class, 'curso_id')->orderBy('ordem')->orderBy('id');
    }
}
