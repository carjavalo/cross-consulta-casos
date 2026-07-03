<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Condiusuario extends Model
{
    protected $table = 'condiusuario';
    protected $primaryKey = 'couscodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['couscodigos', 'cousnombres'];
}
