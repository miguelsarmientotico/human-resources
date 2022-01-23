<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenTipo extends Model
{
    use HasFactory;

    protected $table = 'examen_tipos';
    public $timestamps = false;
}
