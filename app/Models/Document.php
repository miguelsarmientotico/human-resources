<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'documents';

    protected $fillable = [
        'id',
        'inscripcion_id',
        'docname',
        'tipodoc_id',
        'archivo_id',
        'verificado',
        'estado',
        'created_at',
        'updated_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'cuenta_id'
    ];

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class);
    }

    public function tipo_doc()
    {
        return $this->belongsTo(TipoDoc::class,'tipodoc_id');
    }

    public function archivo()
    {
        return $this->belongsTo(Archivo::class);
    }
}