<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoPatrimonioConcepto extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'documento_patrimonio_conceptos';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'descripcion',
        'enlace_documento',
        'nivel',
    ];
}
