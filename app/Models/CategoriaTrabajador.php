<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoriaTrabajador extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'categoria_trabajadores';
    public $timestamps = true;
    protected $fillable = [
        'nombre',
        'descripcion',
        'condicion_trabajador_id',
    ];

    public function condicion_trabajador(){
        return $this->belongsTo(CondicionTrabajador::class, 'condicion_trabajador_id', 'id');
    }
}
