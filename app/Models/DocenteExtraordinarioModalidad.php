<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocenteExtraordinarioModalidad extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'docente_extraordinario_modalidades';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'codigo',
    'concepto',
  ];
}
