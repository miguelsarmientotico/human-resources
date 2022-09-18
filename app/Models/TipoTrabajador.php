<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoTrabajador extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_trabajadores';
    public $timestamps = true;
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

}
