<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deuda extends Model
{
    use HasFactory;
    
    protected $connection = "mysql2";
    protected $table = 'adposdeuda';
    //public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    /* protected $fillable = [
        'nrex',
        'apn',
        'fnac',
        'sex',
        'cesc',
        'procs',
        'obs',
        'fln',
        'flc',
        'crecibos',
        'cdociden',
        'ydeuact',
        'ydeuori',
        'cresols',
        'lhabltdo',
    ]; */

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    /* protected $hidden = [
    ]; */
}
