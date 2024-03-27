<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstadoValidacione extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'estado_validaciones';
    public $timestamps = true;

    protected $fillable = [
        'tipo_estado',
        'validacion_id',
        'user_atencion_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_atencion_id', 'id');
    }
}
