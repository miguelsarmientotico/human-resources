<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoDocumentoArchivos extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tipo_documento_archivos';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'nombre',
    ];
}
