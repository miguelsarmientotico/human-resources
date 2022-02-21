<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ubigeo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'ubigeos';
    public $timestamps = true;

    protected $fillable = [
        'pais',
        'dpto',
        'prov',
        'dist',
        'description',
        'flag_upda',
        'ubigeo',
        'parent_id',
    ];

    //public function parent(){
        //return $this->belongsTo(Ubigeo::class, 'parent_id', 'id');
    //}
}
