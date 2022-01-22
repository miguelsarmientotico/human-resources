<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcesoFaseAula extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'proceso_fase_aulas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'proceso_fase_id',
        'aula_id',
        'capacidad',
        'capacidad_maxima',
        'turno_id',
        'area_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    public function modalidad()
    {
        return $this->belongsTo(ProcesoFase::class, 'proceso_fase_id');
    }

    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
