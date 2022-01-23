<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentacionProceso extends Model
{
    protected $table = 'documentacion_procesos';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'proceso_id',
        'tipo_extraordinario_id',
        'tipodoc_id',
        'descripcion',
        'estado',
        'created_at',
        'updated_at'
    ];

    public function tipodoc()
    {
        return $this->belongsTo(Tipodoc::class);
    }
}

/**
 * 
query{
  documentacion_para_proceso(proceso_id: 3, tipo_extraordinario_id: "D") {
    id
    tipodoc { 
      id
      descripcion
      ext_permitida
      estado
    }
  }
}
 */