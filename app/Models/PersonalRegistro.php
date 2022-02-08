<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalRegistro extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'personal_registros';
    public $timestamps = true;

    protected $fillable = [
        'persona_id',
        'info_idioma_id',
        'info_discapacidad_id',
        'info_licencia_id',
        'info_reconocimiento_id',
    ];

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }
    public function info_idioma(){
        return $this->belongsTo(InfoIdioma::class, 'info_idioma_id', 'id');
    }
    public function info_discapacidad(){
        return $this->belongsTo(InfoDiscapacidad::class, 'info_discapacidad_id', 'id');
    }
    public function info_licencia(){
        return $this->belongsTo(InfoLicencia::class, 'info_licencia_id', 'id');
    }
    public function info_reconocimiento(){
        return $this->belongsTo(InfoReconocimiento::class, 'info_reconocimiento_id', 'id');
    }
}
