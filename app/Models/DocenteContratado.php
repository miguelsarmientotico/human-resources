<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocenteContratado extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'docente_contratados';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'clasificacion_id',
    'modalidad_id',
  ];

  public function docente_detalle(){
    return $this->morphOne(DocenteDetalle::class, 'tipo_docente');
  }
}
