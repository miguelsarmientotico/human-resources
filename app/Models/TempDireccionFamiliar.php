<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempDireccionFamiliar extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_direccion_familiares';
    public $timestamps = true;

    protected $fillable = [
        'ubigeo_id',
        'direccion',
        'referencia',
        'tipo',
        'temp_persona_familiar_id',
    ];
}
