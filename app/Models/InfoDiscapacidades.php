<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoDiscapacidades extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'info_discapacidades';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'tipo_discapacidad_id',
    ];
}
