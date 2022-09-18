<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoDiscapacidad extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_discapacidades';
    public $timestamps = true;

    protected $fillable = [
        'descripcion',
    ];
}
