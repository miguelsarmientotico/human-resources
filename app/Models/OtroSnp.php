<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtroSnp extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'otro_jefe_practicas';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'ingreso_id',
  ];
  public function otro_detalle(){
    return $this->morphOne(OtroDetalle::class, 'tipo_otro');
  }
}
