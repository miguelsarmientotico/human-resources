<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoFamilia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_familiares';
    public $timestamps = true;

    protected $fillable = [
        'descripcion',
    ];
}
