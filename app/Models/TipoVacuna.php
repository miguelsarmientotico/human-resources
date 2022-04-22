<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoVacuna extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_vacunas';
    public $timestamps = true;

    protected $fillable = [
        'descripcion',
    ];
}
