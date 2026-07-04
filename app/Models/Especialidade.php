<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especialidade extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'slug', 'descricao'];

    public function medicos(): HasMany
    {
        return $this->hasMany(Medico::class);
    }
}