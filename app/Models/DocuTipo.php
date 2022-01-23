<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocuTipo extends Model
{
    protected $table = 'docu_tipos';
    //public $incrementing = false;
    //protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'desc',
        'abrev',
        'status',
    ];
}
