<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Verificacion extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'verificaciones';

    public function informacion_rol(){
        return $this->belongsTo(InformacionRol::class, 'informacion_rol_id', 'id');
    }
}
