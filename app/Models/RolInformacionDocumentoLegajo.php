<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RolInformacionDocumentoLegajo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'rol_informacion_documento_legajos';
    public $timestamps = true;

    protected $fillable = [
        'persona_id',
        'documento_legajo_id',
        'rol_id',
        'informacion_rol_id'
    ];

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }
    public function documento_legajo(){
        return $this->belongsTo(DocumentoLegajo::class, 'documento_legajo_id', 'id');
    }
    public function rol(){
        return $this->belongsTo(Rol::class, 'rol_id', 'id');
    }
    public function informacion_rol(){
        return $this->belongsTo(InformacionRol::class, 'informacion_rol_id', 'id');
    }
}
