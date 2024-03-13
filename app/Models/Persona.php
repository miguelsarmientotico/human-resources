<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
    ];

    protected $append = ['dni'];

    public function user()
    {
        return $this->hasOne(User::class, 'email', 'correo_institucional');
    }

    public function documento_identidades()
    {
        return $this->hasMany(DocumentoIdentidad::class, 'persona_id');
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
}
