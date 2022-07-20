<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoDireccion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'info_direcciones';
    public $timestamps = true;

    protected $fillable = [
        'ubigeo_id',
        'direccion',
        'referencia',
        'tipo',
        'persona_id'
    ];

    public function ubigeo_info(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_id', 'id');
    }

    public function pais(){
        return $this->belongsTo(Ubigeo::class, 'pais', 'pais')->orderBy('id','ASC')->first();
    }
}
