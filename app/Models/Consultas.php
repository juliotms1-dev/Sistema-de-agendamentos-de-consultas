<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultas extends Model
{
    //
    protected $table = 'consultas';
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

  
}
