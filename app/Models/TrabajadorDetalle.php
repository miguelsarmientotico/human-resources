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
      [
        'nombre' => 'DOCENTE',
        'codigo' => 'docente',
        'model' => 'DocenteDetalle'
      ],
      [
        'nombre' => 'ADMINISTRATIVO',
        'codigo' => 'administrativo',
        'model' => 'AdministrativoDetalle'
      ],
      [
        'nombre' => 'OTRO',
        'codigo' => 'otro',
        'model' => 'OtroDetalle'
      ]
 
    ];
    return $tipo_trabajadores;
  }
}
