<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ProcesoEscuela extends Model
{
    public $timestamps = false;
    protected $primaryKey = ['proceso_id', 'tipo_extraordinario_id', 'admision_escuela_id'];
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'proceso_id',
        'tipo_extraordinario_id',
        'admision_escuela_id',
        'estado'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    public function proceso()
    {
        return $this->belongsTo(Proceso::class);
    }

    public function admision_escuela()
    {
        return $this->belongsTo(AdmisionEscuela::class);
    }

    protected function setKeysForSaveQuery($query)
    {
        return $query->where('proceso_id', $this->getAttribute('proceso_id'))
            ->where('tipo_extraordinario_id', $this->getAttribute('tipo_extraordinario_id'))
            ->where('admision_escuela_id', $this->getAttribute('admision_escuela_id'));
    }
}
