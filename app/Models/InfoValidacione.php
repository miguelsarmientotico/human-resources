<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class InfoValidacione extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'info_validaciones';
    public $timestamps = true;

    protected $fillable = [
        'tipo_validacion_id',
        'validacion_id',
    ];

    public function tipo_validacion(){
        return $this->belongsTo(TipoValidacione::class);
    }

    public function validacion(){
        return $this->belongsTo(Validacione::class);
    }

    //public function estudio(){
        //return $this->belongsTo(Estudio::class, 'estudio_id', 'id');
    //}
    //public function historial(){
        //return $this->belongsTo(Historial::class, 'historial_id', 'id');
    //}
    //public function categoria(){
        //return $this->belongsTo(TipoCategoria::class, 'tipo_categoria_id', 'id');
    //}
}
