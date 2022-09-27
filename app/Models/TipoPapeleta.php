<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoPapeleta extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tipo_papeleta';
    public $timestamps = true;
}
