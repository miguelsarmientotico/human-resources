<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcesoFase extends Model
{
    use HasFactory;
    protected $table = 'proceso_fases';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'nombre',
        'proceso_id',
        'fase_id',
        'anho',
        'activo',
        'activo_insc',
        'activo_reg',
        'cambios',
        'inacti_insc_cpu',
        'inacti_insc_ext',
        'inacti_insc_ord',
        'inacti_insc_fil',
        'cambio_carrera',
        'tipo_cambio_carrera',
        'activo_busqueda'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    public function proceso()
    {
        return $this->belongsTo(Proceso::class);
    }

    public function fase()
    {
        return $this->belongsTo(Fase::class);
    }

    public function scopeInscripciones_activas($query) {
        return $query->where('activo_insc', '=', true);
    }
}

/*
query {
  procesoFase(id: 1){
    id
    activo
    fase {
      id
      descripcion
    }
    proceso {
      id
			descripcion
    }
  }
}

query {
  procesosInscripcionesActivas {
    id
    activo_insc
    anho
    fase {
      id
      descripcion
    }
    proceso {
      id
			descripcion
    }
  }
}
*/