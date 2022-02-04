<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reconocimientos extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'reconocimientos';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'tipo_reconocimiento_id',
        'tiempo_efectivo',
    ];
}
