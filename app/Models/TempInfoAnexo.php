<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoAnexo extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'temp_info_anexos';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'documento_cv_id',
        'documento_fotografia_id',
        'documento_partida_id',
        'persona_id',
        'temp_persona_id',
    ];
    public function documento_cv()
    {
        return $this->belongsTo(DocumentoLegajo::class, 'documento_cv_id', 'id');
    }
    public function documento_fotografia()
    {
        return $this->belongsTo(DocumentoLegajo::class, 'documento_fotografia_id', 'id');
    }
}
