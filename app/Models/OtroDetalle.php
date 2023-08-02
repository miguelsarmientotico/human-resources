<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtroDetalle extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'otro_detalles';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'tipo_otro_id',
    'tipo_otro_type'
  ];

  public function trabajador_detalle(){
    return $this->morphOne(TrabajadorDetalle::class, 'tipo_trabajador');
  }

  public function tipo_otro(){
    return $this->morphTo();
  }

  public static function tipo_otros(){
    $tipo_otros = [
      'jefe_practica' => [
        'nombre' => 'JEFE DE PRACTICA',
        'model' => 'App\Models\OtroJefePractica'
      ],
      'snp' => [
        'nombre' => 'SNP',
        'model' => 'App\Models\OtroSnp'
      ]
    ];
    return $tipo_otros;
  }
}
