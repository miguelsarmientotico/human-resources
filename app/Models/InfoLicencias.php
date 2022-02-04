<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoLicencias extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'info_licencias';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'tipo_licencia_id',
    ];
}
