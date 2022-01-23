<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Localizacion extends Model
{
    use HasFactory;
    
    protected $connection= 'mysql2';
    protected $table = 'sipc_loca';

    protected $primaryKey = 'codi_loca';
    //protected $keyType = 'string';
}
