<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ubigeos extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'ubigeos';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'codigo',
        'departamento',
        'provincia',
        'distrito',
    ];

}
