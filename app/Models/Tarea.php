<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tarea';
    protected $primaryKey = 'tarecodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['tarecodigos', 'tarenombres'];
}
