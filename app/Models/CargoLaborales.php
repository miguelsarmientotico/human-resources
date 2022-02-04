<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CargoLaborales extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'cargo_laborales';
    public $timestamps = false;
    protected $fillable = [
        'id',
        'nombre',
        'dependencia_id',
    ];
}
