<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HistorialDeclaracionJurada extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'historial_declaracion_juradas';
    public $timestamps = true;
    protected $fillable = [
        'validacion_id',
        'session',
        'declaracion_jurada'
      ];
}
