<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoTics extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'info_tics';
    public $timestamps = true;

    protected $fillable = [
        'documento_legajo_id',
        'persona_id',
        'denominacion',
        'tipo_tics',
        'nivel_tics',
        'certificado',
        'centro_estudio_id',
        'pais_estudio_id',
        'creditos',
        'nro_horas',
        'fecha_inicio',
        'fecha_fin',
        'fecha_emision',
    ];
}
