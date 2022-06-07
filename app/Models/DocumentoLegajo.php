<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoLegajo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'documento_legajos';
    public $timestamps = true;

    protected $fillable = [
        'archivo_id',
        'tipo_documento_legajo_id',
    ];

    public function tipo_documento_legajo(){
        return $this->belongsTo(TipoDocumentoLegajo::class, 'tipo_documento_legajo_id', 'id');
    }

    public function archivo()
    {
        return $this->belongsTo(Archivo::class, 'archivo_id', 'id');
    }
}
