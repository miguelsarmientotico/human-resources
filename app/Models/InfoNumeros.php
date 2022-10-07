<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoNumeros extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'info_numeros';
    public $timestamps = true;

    protected $fillable = [
        'persona_id',
        'numero',
        'descripcion',
        'estado',
        'temp_persona_id',
    ];
}
