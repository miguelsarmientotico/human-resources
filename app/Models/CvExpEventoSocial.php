<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpEventoSocial extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_evento_sociales';
    public $timestamps = true;
    protected $fillable = [
        'tipo_actividad',
        'tipo_participacion',
        'fecha',
        'archivo_id',
        'linea_investigacion',
        'docente_investigador',
        'docente_renacyt',
        'codigo_registro',
        'nivel',
        'asesor_tesis',
        'proyecto_investigacion',
        'produccion_cientifica',
        'registro_propiedad_intelectual',
        'patente_producto',
        'universidad',
        'titulo',
        'tesista',
        'linea_academica_profesional',
        'tipo_programa',
        'fecha_aceptacion',
        'area_investigacion',
        'investigador_principal',
        'otros_investigador',
        'entidad_financia',
        'fecha_inicio',
        'fecha_fin',
        'tipo_produccion',
        'primer_autor_editor',
        'fecha_publicacion',
        'editorial',
        'tipo_propiedad_intelectual',
        'titulo_propiedad_intelectual',
        'pais_registro',
        'tipo_desarrollo',
        'denominacion',
        'persona_id',
    ];
}
