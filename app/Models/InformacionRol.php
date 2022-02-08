<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InformacionRol extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'informacion_roles';
    public $timestamps = true;

    protected $fillable = [
        'codigo',
        'estado',
        'cargo',
        'vinculo_laboral',
        'duracion_semanal_actividades',
        'cargo_laboral_id',
        'categoria',
        'estudio_id',
        'observacion',
        'historial_id',
    ];

    public function cargo_laboral(){
        return $this->belongsTo(CargoLaboral::class, 'cargo_laboral_id', 'id');
    }
    public function estudio(){
        return $this->belongsTo(Estudio::class, 'estudio_id', 'id');
    }
    public function historial(){
        return $this->belongsTo(Historial::class, 'historial_id', 'id');
    }
}
