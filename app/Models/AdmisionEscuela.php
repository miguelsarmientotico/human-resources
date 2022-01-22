<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmisionEscuela extends Model
{
    use HasFactory;

    protected $connection = "pgsql";
    protected $table = 'admision_escuelas';

    public function escuela_dufa()
    {        
        return $this->belongsTo(Escuela::class, 'nues', 'nues');
    }

    public function proceso_escuelas()
    {        
        return $this->hasMany(ProcesoEscuela::class);
    }
}
