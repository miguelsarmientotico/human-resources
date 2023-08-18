<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Familia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'familiares';
    public $timestamps = true;

    protected $fillable = [
        'titular_persona_id',
        'familiar_persona_id',
        'tipo_familiar_id',
        'trabajador_unsa',
    ];

    public function titular_persona(){
        return $this->belongsTo(Persona::class, 'titular_persona_id', 'id');
    }
    public function familiar_persona(){
        return $this->belongsTo(Persona::class, 'familiar_persona_id', 'id');
    }
    public function tipo_familia(){
        return $this->belongsTo(TipoFamilia::class, 'tipo_familiar_id', 'id');
    }
}
