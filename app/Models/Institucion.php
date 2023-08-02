<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institucion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'instituciones';
    public $timestamps = true;

    protected $fillable = [
        'descripcion',
        'tipo_institucion_id',
        'ubigeo_id'
    ];

    public function tipo_institucion(){
        return $this->belongsTo(TipoInstitucion::class, 'tipo_institucion_id', 'id');
    }
    public function ubigeo_info(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_id', 'id');
    }
}
