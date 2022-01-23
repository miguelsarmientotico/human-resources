<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facultad extends Model
{
    use HasFactory;
    protected $connection= 'mysql';
    protected $table = 'actfacu';
    protected $primaryKey = 'facu';
    protected $keyType = 'string';

    function escuelas()
    {
        return $this->hasMany(Escuela::class,'facu','facu');
    }
}
