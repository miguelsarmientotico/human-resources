<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Validacion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'validaciones';
    public $timestamps = true;

    protected $fillable = [
        'persona_id',
        'estado_validacion_id',
    ];

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }

    public function estado_validacion(){
        return $this->belongsTo(EstadoValidacione::class, 'estado_validacion_id', 'id');
    }

    public function info_validaciones(){
        return $this->hasMany(InfoValidacion::class);
    }
}
