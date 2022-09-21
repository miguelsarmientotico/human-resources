<?php

namespace App\Models;

use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rol extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'roles';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'name',
        'guard_name',
        'tipo_rol_id',
    ];

}