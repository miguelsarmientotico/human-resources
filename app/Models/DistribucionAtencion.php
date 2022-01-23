<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistribucionAtencion extends Model
{
    protected $table = 'distribucion_atenciones';
    public $timestamps = false;

    protected $fillable = [
        'operador_id',
        'proceso_fase_id',
        'total',
        'last_assigned_at',
        'atendiendo',
        'last_attended_at',
    ];

    public function operador()
    {
        return $this->belongsTo(Operador::class);
    }

    public function proceso_fase()
    {
        return $this->belongsTo(ProcesoFase::class);
    }
}
