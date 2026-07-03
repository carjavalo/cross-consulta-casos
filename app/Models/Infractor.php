<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Infractor extends Model
{
    protected $table = 'infractor';
    protected $primaryKey = 'infrcodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['infrcodigos', 'infrnombres'];
}
