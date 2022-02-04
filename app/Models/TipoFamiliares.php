<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoFamiliares extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tipo_familiares';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'descripcion',
    ];
}
