<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingresante extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ndoc',
        'nro_expediente',
        'nombres',
        'correo',
        'puntaje',
        'cui'
    ];
}
