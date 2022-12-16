<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Emisore extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'emisores';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];
}
