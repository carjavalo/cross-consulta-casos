<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Localizacion extends Model
{
    protected $table = 'localizacion';
    protected $primaryKey = 'locacodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['locacodigos', 'locanombres'];
}
