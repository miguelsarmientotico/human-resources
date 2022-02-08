<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Archivo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'archivos';
    public $timestamps = true;

    protected $fillable = [
        'nombre_archivo',
        'descripcion_archivo',
        'tipo_documento_archivo_id',
        'mime',
    ];

    public function tipo_documento_archivo(){
        return $this->belongsTo(TipoDocumentoArchivo::class, 'tipo_documento_archivo_id', 'id');
    }
}
