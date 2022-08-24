<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vacaciones extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'vacaciones';
    public $timestamps = true;

    public function contrato()
    {        
        return $this->belongsTo(RolInformacionDocumentoLegajo::class, 'rol_informacion_documento_legajo_id')->withTrashed(); 
    }

    public function previas()
    {
        return $this->hasMany(PreviaVacaciones::class, 'vacaciones_id');
    }
}
