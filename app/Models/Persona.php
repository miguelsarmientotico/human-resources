<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'personas';
    public $timestamps = true;

    protected $fillable = [
        // 'documento_identidad_id',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'info_direccion_id',
        'nacionalidad',
        'sexo',
        'edad',
        'correo_institucional',
        'correo_principal',
        'telefono',    
        'celular',
        'estado_civil',    
        'grupo_sanguineo',
        'fecha_nacimiento',
    ];

    // public function documento_identidad(){
    //     return $this->belongsTo(DocumentoIdentidad::class, 'documento_identidad_id', 'id');
    // }


}
