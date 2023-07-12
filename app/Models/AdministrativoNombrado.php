<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdministrativoNombrado extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'administrativo_nombrados';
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
