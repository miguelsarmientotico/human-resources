<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Idioma extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'idiomas';
    public $timestamps = true;

    protected $fillable = [
        'descripcion',
    ];
}
