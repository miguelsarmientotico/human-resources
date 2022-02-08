<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoInstitucion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_instituciones';
    public $timestamps = true;

    protected $fillable = [
        'descripcion',
    ];
}
