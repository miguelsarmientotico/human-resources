<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CondicionTrabajador extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'condicion_trabajadores';
    public $timestamps = true;
    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo_trabajador_id',
    ];

    public function tipo_trabajador(){
        return $this->belongsTo(TipoTrabajador::class, 'tipo_trabajador_id', 'id');
    }
}
