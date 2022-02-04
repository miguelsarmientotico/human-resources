<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoLegajos extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'documento_legajos';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'archivo_id',
        'tipo_documento_legajo_id',
    ];
}
