<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoValidacion extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'info_validaciones';
    public $timestamps = true;

    protected $fillable = [
        "id",
        "tipo_validacion_id",
        "validacion_id",
        "observacion",
        "estado_id",
    ];

    public function tipo_validacion()
    {
        return $this->belongsTo(TipoValidacione::class, 'tipo_validacion_id', 'id');
    }

    public function validacion()
    {
        return $this->belongsTo(Validacione::class, 'validacion_id', 'id');
    }

    public function estado()
    {
        return $this->belongsTo(InfoValidacionEstado::class, 'estado_id', 'id');
    }
}
