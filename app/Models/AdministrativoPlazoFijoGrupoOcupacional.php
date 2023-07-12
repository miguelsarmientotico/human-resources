<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdministrativoPlazoFijoGrupoOcupacional extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'administrativo_plazo_fijo_grupo_ocupacionales';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'codigo',
    'concepto',
  ];
}
