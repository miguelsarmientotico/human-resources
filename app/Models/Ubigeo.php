<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubigeo extends Model
{
    protected $connection = "pgsql";
    protected $table = 'ubigeos';
    public $timestamps = false;

    // Los que tienen '000000' son paises, los demas pertenecen a peru
    protected $fillable = [
        'pais',
        'dpto',
        'prov',
        'dist',
        'description',
        'flag_upda',
        'ubigeo'
    ];

    public function colegios()
    {
        return $this->hasMany(Colegio::class, 'ubig_dire_id');
    }
    public function ubigeo_parent()
    {
        return $this->belongsTo(Ubigeo::class, 'parent_id','id');
    }
}