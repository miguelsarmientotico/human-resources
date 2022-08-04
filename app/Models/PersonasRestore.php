<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonasRestore extends Model
{
    use HasFactory;
    protected $table = 'personas_restore';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'apellido_paterno',
        'apellido_materno',
        'nombres',
        'num_doc',
    ];
}