<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class TempInfoCv extends Model
{
  use HasFactory,SoftDeletes;
  protected $table = 'temp_info_cvs';
  public $timestamps = true;
  protected $fillable = [
    'info_validacion_id',
  ];

  public function temp_cv_exp_docencias(){
    return $this->hasMany(TempCvExpDocencia::class);
  }
  public function temp_cv_exp_cargos(){
    return $this->hasMany(TempCvExpCargo::class);
  }
  public function temp_cv_exp_externas(){
    return $this->hasMany(TempCvExpExterna::class);
  }
  public function temp_cv_exp_reconocimientos(){
    return $this->hasMany(TempCvExpReconocimiento::class);
  }
  public function temp_cv_exp_publicaciones(){
    return $this->hasMany(TempCvExpPublicacion::class);
  }
  public function temp_cv_exp_evento_profesionales(){
    return $this->hasMany(TempCvExpEventoProfesional::class);
  }
  public function temp_cv_exp_evento_sociales(){
    return $this->hasMany(TempCvExpEventoSocial::class);
  }
  public function temp_cv_exp_actividad_servicios(){
    return $this->hasMany(TempCvExpActividadServicio::class);
  }
  public function temp_cv_exp_reg_profesionales(){
    return $this->hasMany(TempCvExpRegProfesional::class);
  }
  public function temp_cv_exp_membresias(){
    return $this->hasMany(TempCvExpMembresia::class);
  }
}
