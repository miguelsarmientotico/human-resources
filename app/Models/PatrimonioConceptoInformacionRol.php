<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatrimonioConceptoInformacionRol extends Model
{
    use HasFactory;
    protected $table = 'patrimonio_conceptos_informacion_roles';
    public $timestamps = true;    

    protected $fillable = [
        'id',
        'patrimonio_concepto_id',
        'rol_informacion_documento_legajo_id',
        'flag'
    ];

}
