<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocenteExtraordinario extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'docente_extraordinarios';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'modalidad_id',
    'tiempo_id',
  ];

  public function docente_detalle(){
    return $this->morphOne(DocenteDetalle::class, 'tipo_docente');
  }
}
