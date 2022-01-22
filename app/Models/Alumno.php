<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $connection = "mysql";
    protected $table = 'acdiden';

    public function alumno_escuelas()
    {
        return $this->hasMany(AlumnoEscuela::class, 'cui', 'cui');
    }

    public function direccion_alumno()
    {        
        return $this->hasOne(DireccionAlumno::class, 'cui', 'cui');
    }

    public function ubigeo_nacimiento()
    {        
        return $this->belongsTo(Ubigeo::class, 'lun', 'ubigeo');
    } 
}
