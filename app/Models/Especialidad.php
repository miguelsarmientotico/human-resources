<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Especialidad extends Model
{
    use HasFactory;
    
    protected $connection = "mysql";
    protected $table = 'actespe';
    //protected $primaryKey = '';
    public $incrementing = false;
    //protected $keyType = 'string';

    protected $fillable = [
        'nues',
        'numesp',
        'nomesp',
        'plan'
    ];

    /**
     * Get the escuela that owns the Especialidad
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function escuela(): BelongsTo
    {
        return $this->belongsTo(Escuela::class, 'nues', 'nues');
    }
}
