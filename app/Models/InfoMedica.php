<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class InfoMedica extends Model
{
    use HasFactory,SoftDeletes;
    
    protected $table = 'info_medica';
    public $timestamps = true;

    protected $fillable = [
        'persona_id',
        'descripcion_examen',
        'fecha_examen',
        'fecha_inicio_descanso',
        'fecha_fin_descanso',
        'horas_descanso',        
        'documento_legajo_id',
    ];

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
    }
}
