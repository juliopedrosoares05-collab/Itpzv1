<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Centro extends Model
{
    use HasFactory;

    protected $table = 'centros';

    protected $fillable = ['nome', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}
