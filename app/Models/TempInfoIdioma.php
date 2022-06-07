<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoIdioma extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_idiomas';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'idioma_id',
        'es_principal',
        'nivel_conversacion',
        'nivel_escritura',
        'persona_id',
        'documento_legajo_id',
        'temp_persona_id',
        
    ];
<<<<<<< HEAD

    public function documento_legajo(){
        return $this->belongsTo(DocumentoLegajo::class, 'documento_legajo_id', 'id');
=======
    public function idioma(){
        return $this->belongsTo(Idioma::class, 'idioma_id', 'id');
    }

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
>>>>>>> a51805fde34f8e0a9f9d3f6f494195f757420281
    }
}
