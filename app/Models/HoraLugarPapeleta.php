<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HoraLugarPapeleta extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'hora_lugar_papeletas';
    public $timestamps = true;

    protected $fillable = [
        'latitud',
        'longitud',
        'hora_destino',
        'papeleta_id',
    ];
}
