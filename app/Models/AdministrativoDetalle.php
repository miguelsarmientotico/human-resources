<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdministrativoDetalle extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'administrativo_detalles';
  public $timestamps = true;

  protected $fillable = [
    'id',
    'tipo_administrativo_id',
    'tipo_administrativo_type'
  ];

  public function trabajador_detalle(){
    return $this->morphOne(TrabajadorDetalle::class, 'tipo_trabajador');
  }

  public function tipo_administrativo(){
    return $this->morphTo();
  }

  public static function tipo_administrativos(){
    $tipo_administrativos = [
      'nombrado' => [
        'nombre' => 'NOMBRADO',
        'model' => 'App\Models\AdministrativoNombrado'
      ],
      'cas' => [
        'nombre' => 'CAS',
        'model' => 'App\Models\AdministrativoCas'
      ],
      'plazo_fijo' => [
        'nombre' => 'PLAZO FIJO',
        'model' => 'App\Models\AdministrativoPlazoFijo'
      ]
    ];
    return $tipo_administrativos;
  }
}
