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
        'nombre',
        'mime',
        'path',
        'extension',
        'uploaded_at',
        'user_id',
        'alias',
    ];

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
    }
}
