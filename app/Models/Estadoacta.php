<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estadoacta extends Model
{
    protected $table = 'estadoacta';
    protected $primaryKey = 'esaccodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['esaccodigos', 'esacnombres'];
}
