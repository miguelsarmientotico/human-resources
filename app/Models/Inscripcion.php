<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'inscripciones';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'postulante_id',
        'proceso_fase_id',
        'nro_expediente',
        'codigo_web',
        'nues',
        'numesp',
        'instrumento_id',
        'sede',
        'tipo_extraordinario_id',
        'estado',
        'esta_segu',
        'nro_resolucion',
        'created_at',
        'updated_at',
        'finished_at',
        'cuenta_id',
        'correo_ceprunsa',
        'puntaje'
    ];

    protected $attributes = [
        'sede' => 'A',
        'estado' => '1',
        'esta_segu' => '3'
    ];

    public function documentos()
    {
        return $this->hasMany(Document::class);
    }

    public function postulante()
    {
        return $this->belongsTo(Postulante::class);
    }

    public function proceso_fase()
    {
        return $this->belongsTo(ProcesoFase::class);
    }

    public function recibos()
    {
        return $this->hasMany(Recibo::class);
    }

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class);
    }

    public function instrumento()
    {
        return $this->belongsTo(Instrumento::class);
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'nues', 'nues');
    }

    public function escuela_area()
    {
        return $this->belongsTo(AdmisionEscuela::class, 'nues', 'nues');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'numesp', 'numesp')->where('nues', '=', $this->nues)->whereRaw('plan = (select max(plan) from actespe where nues = ?)', [$this->nues]);
    }

    public function tipo_extraordinario()
    {
        return $this->belongsTo(TipoExtraordinario::class);
    }

    public function atenciones()
    {
        return $this->hasMany(Atencion::class);
    }

    public function inscripcion_carnet()
    {
        return $this->hasOne(InscripcionCarnet::class,'inscripcion_id');
    }

    public function aula_asignada()
    {
        return $this->belongsTo(ProcesoFaseAula::class,'proceso_fase_aula_id');
    }
}
/**
 * mutation {
  inscribir(input: {postulante_id: 1, proceso_fase_id: 81, nues: "452"}) {
    status
    inscripcion {
      id
      codigo_web
      created_at
      estado
      tipo_extraordinario {
        id
        descripcion
      }
      esta_segu
    }
  }
}

query {
            inscripciones {
                escuela {
                  nues
                }
                id
              	estado
              	sede
            }
        }
 */