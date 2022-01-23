<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Colegio extends Model
{
    use SoftDeletes;
    protected $connection = "pgsql";
    protected $table = 'colegios';
    protected $primaryKey = 'codigo';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'codigo',
        'nombre',          //! id del area al que va dirigido el circular. (grupo de dependencias)
        'tipo',     //! fecha de publicacion
        'nivel',       //! numero de dias que estara habilitado desde su publicacion
        'pais',     //! si es importante se debe notificar a todos los usuarios
        'ubig_dire_id',       //! si de debe responder -> hay que crear un foro
        'created_at',
        'updated_at',
        'cuenta_id',
        'cuenta_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'cuenta_id'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        //'published_at' => 'datetime',
    ];

    /**
     * Documento de la universidad que lo inicia.
     */
    public function ubig_dire()
    {
        return $this->belongsTo(Ubigeo::class);
    }

    public function ubigeo()
    {        
        return $this->belongsTo(Ubigeo::class, 'ubig_dire_id', 'ubigeo');
    } 

    public function direccion_alumno()
    {        
        return $this->belongsTo(DireccionAlumno::class, 'codigo', 'ccol');
    } 
}
