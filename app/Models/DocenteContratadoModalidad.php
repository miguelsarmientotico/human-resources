<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocenteContratadoModalidad extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'docente_contratado_modalidades';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'codigo',
    'concepto',
  ];
}
