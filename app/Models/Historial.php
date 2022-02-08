<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Historial extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'historiales';
    public $timestamps = true;

    protected $fillable = [
        'tipo_periodo_id',
        'fecha_inicio',
        'fecha_fin',
    ];

    public function tipo_periodo(){
        return $this->belongsTo(TipoPeriodo::class, 'tipo_periodo_id', 'id');
    }
}
