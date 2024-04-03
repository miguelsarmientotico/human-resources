<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoAnexo extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'info_anexos';
    public $timestamps = true;

    protected $fillable = [
        'documento_cv_id',
        'documento_fotografia_id',
        'documento_partida_id',
        'persona_id',
    ];
}
