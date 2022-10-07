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
        'id',
        'pais',
        'dpto',
        'prov',
        'dist',
        'description',
        'flag_upda',
        'ubigeo',
        'parent_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function ubigeo_parent()
    {
        return $this->belongsTo(Ubigeo::class, 'parent_id', 'id');
    }
}
