<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Causa extends Model
{
    protected $table = 'causa';
    protected $primaryKey = ['tiorcodigos', 'evencodigos', 'causcodigos'];
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['tiorcodigos', 'evencodigos', 'causcodigos', 'causnombres'];
}
