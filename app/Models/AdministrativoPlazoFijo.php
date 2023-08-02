<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdministrativoPlazoFijo extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'administrativo_plazo_fijos';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'grupo_ocupacional_id',
    'ingreso_id',
    'nivel_remunerativo_id',
  ];
  public function administrativo_detalle(){
    return $this->morphOne(AdministrativoDetalle::class, 'tipo_administrativo');
  }
}
