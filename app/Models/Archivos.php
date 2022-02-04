<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Archivos extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'archivos';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'nombre',
        'descripcion',
        'tipo_documento_archivo_id',
        'mime_id',
        'enlace',
    ];
}
