<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion2Carrera extends Model
{
    protected $table = 'inscripcion_2carreras';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'inscripcion_id',
        'nues',
        'numesp',
        'instrumento_id',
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

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class);
    }

    public function instrumento()
    {
        return $this->belongsTo(Instrumento::class);
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'nues', 'nues');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'numesp', 'numesp')->where('nues', '=', $this->nues);
    }
}
