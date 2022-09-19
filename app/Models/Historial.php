<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Historial extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'historiales';
    public $timestamps = true;

    protected $fillable = [
        'tipo_periodo_id',
        'fecha_inicio',
        'fecha_fin',
        'documento_legajo_id',
    ];

    protected $append = [ 'day_count' ];

    public function tipo_periodo(){
        return $this->belongsTo(TipoPeriodo::class, 'tipo_periodo_id', 'id');
    }

    public function documento_legajo(){
        return $this->belongsTo(DocumentoLegajo::class, 'documento_legajo_id', 'id');
    }

    public function getDayCountAttribute(){
        $inicio = Carbon::parse($this->fecha_inicio);
        $fin = Carbon::parse($this->fecha_fin);
        $days = $inicio->diffInDays($fin);
        return $days;
    }
}
