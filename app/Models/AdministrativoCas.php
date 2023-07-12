<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdministrativoCas extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'administrativo_cas';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'ingreso_id',
  ];

  public function administrativo_detalle(){
    return $this->morphOne(AdministrativoDetalle::class, 'tipo_administrativo');
  }
}
