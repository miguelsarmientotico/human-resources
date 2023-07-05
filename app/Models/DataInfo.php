<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataInfo extends Model
{
    use HasFactory;
    protected $table = 'data_info';
    public $timestamps = true;

    protected $fillable = [
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'documento_identidad',
    ];
}
