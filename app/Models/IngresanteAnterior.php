<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngresanteAnterior extends Model
{
    use HasFactory;

    protected $connection = "mysql2";
    protected $table = 'ingresantes_ant';

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'cesc', 'escu');
    }
}
