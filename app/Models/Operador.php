<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Operador extends Model
{
    use SoftDeletes;

    protected $table = 'operadores';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'is_admin',
        'supervisor_id',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id')->select(['id', 'firstname', 'fathername', 'mothername', 'email', 'docu_tipo_id', 'ndoc']);
    }

    public function distribucion_atenciones()
    {
        return $this->hasMany(DistribucionAtencion::class)->where('atendiendo',true);
    }
}
