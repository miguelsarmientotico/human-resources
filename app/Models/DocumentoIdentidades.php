<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoIdentidades extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'documento_identidades';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'tipo_documento_id',
        'numero_documento',
        'servicio_militar',
        'arma_militar',
        'clase_militar',
        'grado_militar',
    ];
}
