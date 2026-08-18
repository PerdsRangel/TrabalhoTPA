<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arquivo extends Model
{
    protected $table = 'arquivos';

    protected $primaryKey = 'id_arquivo';

    protected $fillable = [
        'id_usuario',
        'id_repositorio',
        'titulo',
        'tipo_arquivo',
        'caminho_arquivo',
        'tamanho',
        'texto_extraido',
        'data_upload'
    ];

    public function usuario()
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function repositorio()
    {
        return $this->belongsTo(
            Repositorio::class,
            'id_repositorio',
            'id_repositorio'
        );
    }
}