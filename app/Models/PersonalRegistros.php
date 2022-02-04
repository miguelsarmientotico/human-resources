<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalRegistros extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'personal_registros';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'info_reconocimiento_id',
        'info_licencia_id',
        'info_discapacidad_id',
        'info_idioma_id',
    ];
}
