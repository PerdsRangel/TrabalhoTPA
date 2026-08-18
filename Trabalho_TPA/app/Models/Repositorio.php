<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repositorio extends Model
{
    protected $table = 'repositorios';

    protected $primaryKey = 'id_repositorio';

    protected $fillable = [
        'id_projeto',
        'nome',
        'descricao',
        'tipo_repositorio',
        'data_criacao'
    ];

    public function projeto()
    {
        return $this->belongsTo(
            Projeto::class,
            'id_projeto',
            'id_projeto'
        );
    }
}