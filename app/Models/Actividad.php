<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    protected $table = 'actividad';
    protected $primaryKey = 'acticodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['acticodigos', 'actinombres'];
}
