<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Idiomas extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'idiomas';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'descripcion',
    ];
}
