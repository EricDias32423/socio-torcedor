<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoticiaJornal extends Model
{
    protected $table = 'noticia';
    protected $fillable = ['titulo', 'conteudo', 'autor', 'categoria'];
}
