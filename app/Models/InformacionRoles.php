<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InformacionRoles extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'informacion_roles';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'codigo',
        'estado',
        'vinculo_laboral',
        'duracion_semanal_actividades',
        'categoria',
        'observacion',
        'cargo_laboral_id',
        'estudio_id',
        'historial_id',
    ];
}
