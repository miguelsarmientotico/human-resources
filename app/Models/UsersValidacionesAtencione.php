<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsersValidacionesAtencione extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'users_validaciones_atenciones';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'validacion_id',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function validacion(){
        return $this->belongsTo(Validacione::class, 'validacion_id', 'id');
    }
}
