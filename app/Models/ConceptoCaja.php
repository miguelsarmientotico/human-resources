<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConceptoCaja extends Model
{
    use HasFactory;

    protected $connection = "pgsql_caja";
    protected $table = 'conceptos';
}
