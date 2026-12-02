<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $table = 'materiais';

    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nome',
        'descricao',
        'id_categoria',
        'id_localizacao',
        'quantidade',
        'quantidade_disponivel',
        'quantidade_minima',
        'estado',
        'tipo_material',
        'imagem',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function localizacao(): BelongsTo
    {
        return $this->belongsTo(Localizacao::class, 'id_localizacao');
    }
}
