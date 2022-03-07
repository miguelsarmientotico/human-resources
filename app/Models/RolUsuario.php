<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RolUsuario extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'rol_usuarios';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];
}
