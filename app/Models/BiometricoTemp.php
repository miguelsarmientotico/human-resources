<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiometricoTemp extends Model
{
    use HasFactory;
    protected $table = 'biometrico_temp';

    public function tipo_trabajador(){
        return $this->belongsTo(TipoTrabajador::class, 'tipo_trabajador_id', 'id');
    }

    public function biometrico(){
        return $this->belongsTo(Biometrico::class, 'biometrico_id', 'id');
    }
    
    public function documento(){
        return $this->belongsTo(DocumentoIdentidad::class, 'numero_documento', 'numero_documento');
    }
}