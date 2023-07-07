<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtroDetalle extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'otro_detalles';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'tipo_otro_id',
    'tipo_otro_type'
  ];

  public function trabajador_detalle(){
    return $this->morphOne(TrabajadorDetalle::class, 'tipo_trabajador');
  }

  public function tipo_otro(){
    return $this->morphTo();
  }
}
