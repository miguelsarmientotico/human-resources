<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroInscripcion extends Model
{
    use HasFactory;

    protected $connection = "mysql2";    
    protected $table = 'regi_inscripcion'; 
    public $timestamps = false;

    public function postulante()
    {
        return $this->belongsTo(PostulanteAntiguo::class, 'post_id' , 'post_id');
    }
}
