<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoMovimiento extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_movimientos';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'descripcion',
        'razon'
    ];
}
