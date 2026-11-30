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
        'imagem',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    protected $hidden = [
        'senha',
    ];
}
