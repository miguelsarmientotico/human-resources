<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserEmisore extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'user_emisores';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'user_id',
        'emisor_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
