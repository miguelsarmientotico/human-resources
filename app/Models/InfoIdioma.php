<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoIdioma extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'info_idiomas';
    public $timestamps = true;

    protected $fillable = [
        'idioma_id',
        'es_principal',
        'nivel_conversacion',
        'nivel_escritura',
        'persona_id',
        'documento_legajo_id'
    ];

    public function idioma(){
        return $this->belongsTo(Idioma::class, 'idioma_id', 'id');
    }

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
    }
}
