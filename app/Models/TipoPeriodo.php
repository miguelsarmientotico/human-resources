<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoPeriodo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_periodos';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'descripcion',
    ];
}
