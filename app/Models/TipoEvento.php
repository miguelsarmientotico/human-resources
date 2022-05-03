<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoEvento extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_eventos';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];
}
