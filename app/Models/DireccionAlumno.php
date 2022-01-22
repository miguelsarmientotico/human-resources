<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DireccionAlumno extends Model
{
    use HasFactory;

    protected $connection = "mysql";
    protected $table = 'acdidir';

    public function alumno()
    {        
        return $this->belongsTo(Alumno::class, 'cui', 'cui');
    } 

    public function colegio()
    {        
        return $this->hasOne(Colegio::class, 'codigo', 'ccol');
    }
}
