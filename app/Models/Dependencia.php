<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dependencia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'dependencias';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'parent_id',
        'acronimo',
        'short',
    ];

    public function parent(){
        return $this->belongsTo(Dependencia::class, 'parent_id', 'id');
    }

    public function sub_dependencias()
    {
        return $this->hasMany(Dependencia::class,'parent_id');
    }
}
