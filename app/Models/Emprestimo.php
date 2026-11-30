<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Emprestimo extends Model
{
    protected $table = 'emprestimos';

    protected $fillable = [
        'id_usuario',
        'data_emprestimo',
        'data_devolucao',
        'status',
        'observacao',
    ];

    protected function casts(): array
    {
        return [
            'data_emprestimo' => 'datetime',
            'data_devolucao' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ItemEmprestimo::class, 'id_emprestimo');
    }
}
