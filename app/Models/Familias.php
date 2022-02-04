<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Familias extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'familias';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'persona_id',
        'familiar_id',
        'tipo_familiar_id',
    ];
}
