<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    //
    protected $table = 'doctors';
    protected $fillable = [
        'nome',
        'foto',
        'telefone',
        'email',
        'senha',
        'morada',
        'especialidade',
    ];

  
}
