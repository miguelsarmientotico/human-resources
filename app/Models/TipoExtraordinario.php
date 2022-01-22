<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoExtraordinario extends Model
{
    protected $table = 'tipo_extraordinarios';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'descripcion',
        'estado'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    
}

/**
 * 
query {
  tipoExtraordinarios {
      id
      descripcion
      estado
  }
}
 */