<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Papeleta extends Model
{
    use HasFactory;
    protected $table = 'papeleta';
    public $timestamps = true;

    public function rol_informacion_documento_legajo()
    {
        return $this->belongsTo(RolInformacionDocumentoLegajo::class, 'rol_informacion_documento_legajo_id', 'id');
    }

    public function contrato()
    {
        return $this->belongsTo(RolInformacionDocumentoLegajo::class, 'rol_informacion_documento_legajo_id')->withTrashed();
    }

    public function dependencia_destino()
    {
        return $this->belongsTo(Dependencia::class, 'dependencia_destino_id', 'id');
    }

    public function tipo_papeleta()
    {
        return $this->belongsTo(TipoPapeleta::class, 'tipo_papeleta_id', 'id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function historial_hora_lugar()
    {
        return $this->hasMany(HoraLugarPapeleta::class, 'papeleta_id', 'id');
    }
}
