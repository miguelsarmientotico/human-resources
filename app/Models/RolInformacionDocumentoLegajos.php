<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RolInformacionDocumentoLegajos extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'rol_informacion_documento_legajos';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'persona_id',
        'documento_legajo_id',
        'rol_id',
        'informacion_rol_id',
    ];
}
