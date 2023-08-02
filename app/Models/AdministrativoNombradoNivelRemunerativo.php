<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdministrativoNombradoNivelRemunerativo extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'administrativo_nombrado_nivel_remunerativos';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'codigo',
    'concepto',
  ];
}
