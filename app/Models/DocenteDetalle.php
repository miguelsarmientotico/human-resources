<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocenteDetalle extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'docente_detalles';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'tipo_docente_id',
    'tipo_docente_type'
  ];

  public function trabajador_detalle(){
    return $this->morphOne(TrabajadorDetalle::class, 'tipo_trabajador');
  }

  public function tipo_docente(){
    return $this->morphTo();
  }
}
