<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostulanteAntiguo extends Model
{
    use HasFactory;

    protected $connection = "mysql2";
    protected $table = 'postulante'; 
    public $timestamps = false;
    protected $primaryKey = 'post_id';

    public function regi_inscripciones()
    {
        return $this->hasMany(RegistroInscripcion::class, 'post_id' , 'post_id');
    }
}
