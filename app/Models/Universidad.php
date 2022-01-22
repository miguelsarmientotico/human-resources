<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Universidad extends Model
{
    protected $table = 'universidades';

    protected $fillable = [
        'tipo',
        'nombre',
        'fecha_creacion',
        'status',
        'cuenta_id',
        'licenciada'
    ];
}
