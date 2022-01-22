<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Escuela extends Model
{
    use HasFactory;

    protected $connection= 'mysql';
    protected $table = 'actescu';
    protected $primaryKey = 'nues';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'area',
        'facu',
        'nive',
        'nues',
        'escu',
        'espe',
        'nesc',
        'fin',
        'ffin',
        'napr',
        'flc',
        'fln',
        'hom',
        'muj',
        'ctes',
        'ninv',
        'nnor',
        'nseg',
        'nter',
        'ncua',
        'total',
        'cegre',
    ];

    public function alumno_escuelas()
    {
        return $this->hasMany(AlumnoEscuela::class, 'nues', 'nues');
    }

    /**
     * Get the especialidad associated with the Escuela
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function especialidad(): HasOne
    {
        return $this->hasOne(Especialidad::class, 'nues', 'nues');
    }

    /**
     * Get all of the especialidades for the Escuela
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function especialidades(): HasMany
    {
        return $this->hasMany(Especialidad::class, 'nues', 'nues');
    }

    public function ingresantes_anteriores()
    {
        return $this->hasMany(IngresanteAnterior::class, 'cesc', 'escu');
    }
    
    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'facu', 'facu');
    }

    public function admision_escuela()
    {        
        return $this->hasOne(AdmisionEscuela::class, 'nues', 'nues');       
    }
}