<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    protected $table = 'funcionarios';

    protected $fillable = [
        'nome',
        'email',
        'cargo',
        'senha',
    ];

    protected $hidden = [
        'senha',
    ];
}
