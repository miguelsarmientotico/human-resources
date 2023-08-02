<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoDocumentoEmisore extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_documento_emisores';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'controlador',
    ];
}
