<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GradoAcademico extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'grado_academicos';    
    public $timestamps = true;

    protected $fillable = [
        'descripcion',
    ];
}
