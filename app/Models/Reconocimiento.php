<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reconocimiento extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'reconocimientos';
    public $timestamps = true;

    protected $fillable = [
        'tipo_reconocimiento_id',
        'tiempo_efectivo_unsa'
    ];

    public function tipo_reconocimiento(){
        return $this->belongsTo(TipoReconocimiento::class, 'tipo_reconocimiento_id', 'id');
    }
}
