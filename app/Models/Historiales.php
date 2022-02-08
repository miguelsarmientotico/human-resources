<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Historiales extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'historiales';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'tipo_periodo_id',
        'fecha_inicio',
        'fecha_fin',
    ];
}
