<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'ext',
        'mime',
        'path',
        'unlinked',
        'uploaded_at',
        'user_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    /**
     * Documento de la universidad que lo inicia.
     */
    public function document()
    {
        return $this->hasOne(Document::class);
    }

    public function archivos()
    {
        return $this->hasMany(Archivo::class);
    }
}