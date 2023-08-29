<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HistorialUsuario extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'historial_usuarios';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'nombre_tabla',
        'statement',
        'tabla_id',
        'descripcion',
    ];
    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function validacion(){
        return $this->belongsTo(Validacion::class, 'tabla_id', 'id');
    }
}
