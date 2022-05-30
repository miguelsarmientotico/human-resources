<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoFamiliar extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_familiares';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'titular_persona_id',
        'familiar_persona_id',
        'tipo_familiar_id',
        '$temp_persona_id',
    ];
}
