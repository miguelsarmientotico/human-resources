<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CargoLaboral extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cargo_laborales';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'dependencia_id',
    ];

    public function dependencia(){
        return $this->belongsTo(Dependencia::class, 'dependencia_id', 'id');
    }
}
