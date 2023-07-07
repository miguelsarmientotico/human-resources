<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdministrativoDetalle extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'administrativo_detalles';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'tipo_administrativo_id',
    'tipo_administrativo_type'
  ];

  public function trabajador_detalle(){
    return $this->morphOne(TrabajadorDetalle::class, 'tipo_trabajador');
  }

  public function tipo_administrativo(){
    return $this->morphTo();
  }
}
