<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ubicacion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'ubicaciones';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(Ubicacion::class, 'parent_id', 'id');
    }
}
