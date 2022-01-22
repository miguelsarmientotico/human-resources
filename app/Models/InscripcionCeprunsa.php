<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InscripcionCeprunsa extends Model
{
    protected $table = 'inscripciones_ceprunsa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'inscripcion_id',
        'aula_id',
        'turno',
        'created_at',
        'updated_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];
}
