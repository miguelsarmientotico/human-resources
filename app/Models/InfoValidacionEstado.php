<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoValidacionEstado extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'info_validacion_estados';
    public $timestamps = true;

    protected $fillable = [
        "id",
        "nombre",
        "descripcion",
    ];
}
