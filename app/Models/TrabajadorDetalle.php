<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrabajadorDetalle extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'trabajador_detalles';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'tipo_trabajador_id',
    'tipo_trabajador_type'
  ];

  public function tipo_trabajador(){
    return $this->morphTo();
  }
  public static function tipo_trabajadores(){
    $tipo_trabajadores = [
      'docente' => [
        'nombre' => 'docente',
        'model' => 'App\Models\DocenteDetalle'
      ],
      'administrativo' => [
        'nombre' => 'administrativo',
        'model' => 'App\Models\AdministrativoDetalle'
      ]
    ];
    return $tipo_trabajadores;
  }
}
