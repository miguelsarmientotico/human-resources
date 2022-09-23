<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Papeleta extends Model
{
    use HasFactory;
    protected $table = 'papeleta';

    public function rol_informacion_documento_legajo(){
        return $this->belongsTo(RolInformacionDocumentoLegajo::class, 'rol_informacion_documento_legajo_id', 'id');
    }

}
