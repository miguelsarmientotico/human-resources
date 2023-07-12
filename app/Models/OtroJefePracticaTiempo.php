<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtroJefePracticaTiempo extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'otro_jefe_practica_tiempos';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'codigo',
    'concepto',
  ];
}
