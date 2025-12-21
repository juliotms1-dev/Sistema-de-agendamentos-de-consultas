<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administradores extends Model
{
    //
    protected $table = 'administradores';
    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'senha',
        'morada',

    ];

}
