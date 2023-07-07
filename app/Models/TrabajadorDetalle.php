<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrabajadorDetalle extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'trabajador_detalles';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'tipo_trabajador_id',
    'tipo_trabajador_type'
  ];

  public function tipo_trabajador(){
    return $this->morphTo();
  }
}
