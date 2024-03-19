<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use PhpParser\Node\Stmt\TryCatch;

class Persona extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'personas';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        // 'info_direccion_id',
        'nacionalidad',
        'sexo',
        'correo_institucional',
        'correo_principal',
        'estado_civil',
        'grupo_sanguineo',
        'fecha_nacimiento',
        'path',
        'resumen_ejecutivo',
    ];

    protected $append = [
        'dni',
        'validacion_datos_personales',
        'validacion_cv',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'email', 'correo_institucional');
    }

    public function documento_identidades()
    {
        return $this->hasMany(DocumentoIdentidad::class, 'persona_id');
    }
    public function info_numeros()
    {
        return $this->hasMany(InfoNumeros::class, 'persona_id');
    }

    public function getDniAttribute()
    {
        $dni = $this->documento_identidades()->get()->filter(function ($documento) {
            return $documento->tipo_documento_id === 1;
        });
        if (count($dni) !== 0) {
            return $dni[0]->numero_documento;
        } else {
            return '11111111';
        }
    }

    public function validaciones()
    {
        return $this->hasMany(Validacion::class, 'persona_id');
    }

    public function getValidacionDatosPersonalesAttribute()
    {
        $validaciones = $this->validaciones()->with('formulario_validacion_tipo')->get()->filter(function ($validacion) {
            try {
                return $validacion->formulario_validacion_tipo->nombre === 'DATOS PERSONALES';
            } catch (\Throwable $th) {
                return false;
            }
        });
        if (count($validaciones) !== 0) {
            return $validaciones->first();
        } else {
            return null;
        }
    }

    public function getValidacionCvAttribute()
    {
        $validaciones = $this->validaciones()->with('formulario_validacion_tipo')->get()->filter(function ($validacion) {
            try {
                return $validacion->formulario_validacion_tipo->nombre === 'CV';
            } catch (\Throwable $th) {
                return false;
            }
        });
        if (count($validaciones) !== 0) {
            try {
                return $validaciones->first();
            } catch (\Throwable $th) {
                //var_dump(count($validaciones));
                //var_dump($validaciones->first());
                return null;
            }
        } else {
            return null;
        }
    }
}
