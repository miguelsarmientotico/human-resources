<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postulante extends Model
{
    use HasFactory;
    //protected $keyType = 'bigint';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'user_id',
        'fnac',
        'ubig_naci_id',
        'sexo',
        'ubig_dire_id',
        'direccion',
        'telefono',
        'telefono_emergencia',
        'colegio_id',   // CCOL CHAR(4)
        'ano_egre',
        'universidad_id',
        'siac',
        'cuenta_id',
        'colegio_ext',
        'postulante_nuevo',
        'revisado',
        'cui'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        //'published_at' => 'datetime',
    ];

    /**
     * Documento de la universidad que lo inicia.
     */
    /*public function colegio()
    {
        return $this->belongsTo(Colegio::class);
    }*/

    /**
     * Get the user that owns the Postulante
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function colegio()
    {
        return $this->belongsTo(Colegio::class, 'colegio_id', 'codigo');
    }

    public function universidad()
    {
        return $this->belongsTo(Universidad::class);
    }

    public function ubigeo_direccion()
    {
        return $this->belongsTo(Ubigeo::class, 'ubig_dire_id', 'ubigeo');
    }

    public function ubigeo_nacimiento()
    {
        return $this->belongsTo(Ubigeo::class, 'ubig_naci_id', 'ubigeo');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}

/*mutation {
  createPostulante(input: {user_id: 1, fnac: "09-12-96", ubig_naci_id: 2, ubig_dire_id: 3, sexo: Masculino, direccion: "Av. Miguel Grau 205", telefono:"054-324152", colegio_id: 1, ano_egre: 2013}) {
    id
  }
}*/

/*query {
  postulante(id: 1) {
    id
		user {
      firstname
      fathername
      mothername
      dni
      email
    }
    colegio {
      nombre
    }
  }
}

mutation {
  updatePostulante(input: {
      postulante_id: 1
      email: "rhualla@unsa.edu.pe"
      ubig_dire_id: 1
      direccion: "av siempre viva 205"
      telefono: "234152"
  }) {
    status
    message
  }
}

mutation {
  updatePostulante(input: {
      postulante_id: 2
    	email:"rhualla@unsa.edu.pe"
      ubig_dire_id: 3
      direccion: "alejandro von humbolt a1"
      telefono: "255454"
  }) {
    status
    message
  }
}

{
	"user_id": 1, 
	"fnac": "1996-12-09", 
	"ubig_naci_id": 2, 
	"ubig_dire_id": 3, 
	"sexo": "M", 
	"direccion": "Av. Miguel Grau 205", 
	"telefono":"054-324152", 
	"colegio_id": 1, 
	"ano_egre": 2013
}
*/