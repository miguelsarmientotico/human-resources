<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ValidacionObservacion extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'validacion_observaciones';
    public $timestamps = true;

    public $fillable = [
        'tab_name',
        'descripcion',
        'estado_validacion_id',
    ];

    protected $append = [];
}
