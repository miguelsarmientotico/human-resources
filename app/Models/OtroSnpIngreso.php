<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtroSnpIngreso extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'otro_snp_ingresos';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'codigo',
    'concepto',
  ];
}
