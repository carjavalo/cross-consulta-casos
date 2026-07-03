<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Segurisocial extends Model
{
    protected $table = 'segurisocial';
    protected $primaryKey = 'sesocodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['sesocodigos', 'sesonombres'];
}
