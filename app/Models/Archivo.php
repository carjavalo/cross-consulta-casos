<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    protected $table = 'archivos';
    protected $primaryKey = 'archcodigon';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['archcodigon', 'archnombres', 'archtipo', 'archrelacion', 'archruta'];
}
