<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InscripcionCarnet extends Model
{
    use HasFactory;
    protected $table = 'inscripcion_carnets';

    public function inscripcion()
    {
        return $this->hasOne(Inscripcion::class);
    }
    
    public function localizacion()
    {
        return $this->hasOne(Localizacion::class,'codi_loca','cod_pabellon');
    }

}
