<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocenteNombrado extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'docente_nombrados';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'categoria_id',
    'regimen_id',
  ];

  public function docente_detalle(){
    return $this->morphOne(DocenteDetalle::class, 'tipo_docente');
  }
}
