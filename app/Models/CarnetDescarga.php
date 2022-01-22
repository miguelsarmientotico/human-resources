<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarnetDescarga extends Model
{
    use HasFactory;

    protected $table = 'carnet_descargas';
    public $timestamps = false;
}
