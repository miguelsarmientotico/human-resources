<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemporalPersona extends Model
{
    use HasFactory;
    protected $table = 'temporal_persona';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'dni',
        'correo',
    ];
}
