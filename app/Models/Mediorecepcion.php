<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mediorecepcion extends Model
{
    protected $table = 'mediorecepcion';
    protected $primaryKey = 'merecodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['merecodigos', 'merenombres'];
}
