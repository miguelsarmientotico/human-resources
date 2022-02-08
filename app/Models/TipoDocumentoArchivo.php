<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoDocumentoArchivo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_documento_archivos';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
    ];
}
