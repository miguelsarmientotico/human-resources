<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class TipoValidacione extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_validaciones';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'nombre',
        'url',
    ];
}
