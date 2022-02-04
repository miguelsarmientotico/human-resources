<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dependencias extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'dependencias';
    public $timestamps = true;
    protected $fillable = [
        'id',
        'nombre',
        'dependencia_parent_id',
    ];
}
