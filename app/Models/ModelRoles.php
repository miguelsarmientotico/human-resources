<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelRoles extends Model
{    
    protected $table = 'model_has_roles';
    public $timestamps = true;

    protected $fillable = [
        'role_id',
        'model_type',
        'model_id'
    ];
    // public function instituciones(){
    //     return $this->belongsToMany('app\Models\Institucion');
    // }

}
