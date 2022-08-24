<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreviaVacaciones extends Model
{
    use HasFactory;
    protected $table = 'previa_vacaciones';
    public $timestamps = true;

    public function user()
    {        
        return $this->belongsTo(User::class, 'user_id')->withTrashed(); 
    }

    public function vacaciones()
    {        
        return $this->belongsTo(Vacaciones::class, 'vacaciones_id')->withTrashed(); 
    }
}
