<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BancoBcp extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'banco_bcp';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    
    protected $fillable = [
        'id',
        'post_id',
        'insc_id',
        'esta_id',
        'ndoc',
        'flag',
        'anho', 
        'insc_codi_web',
        'oper',
        'mont_calc',
        'nro_reso',
        'tipo_pag'  // i: insc + p: pension 1 + s: suficiencia, p2, p3.
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];
}
