<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Justificacion extends Model
{
    use HasFactory;
    protected $table = 'justificacion';

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class, 'documento_legajos_id', 'id');
    }
}
