<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoAdicional extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'info_direcciones';
    public $timestamps = true;

    protected $fillable = [
        'ubigeo_id',
        'direccion',
        'referencia',
        'tipo'
    ];

    public function ubigeo(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_id', 'id');
    }
}
