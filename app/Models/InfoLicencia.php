<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoLicencia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'info_licencias';
    public $timestamps = true;

    protected $fillable = [
        'tipo_licencia_id',
    ];

    public function tipo_licencia(){
        return $this->belongsTo(TipoLicencia::class, 'tipo_licencia_id', 'id');
    }
}
