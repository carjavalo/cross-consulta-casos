<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tipoorden extends Model
{
    protected $table = 'tipoorden';
    protected $primaryKey = 'tiorcodigos';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['tiorcodigos', 'tiornombres'];

    public function eventos()
    {
        return $this->hasMany(Evento::class, 'tiorcodigos', 'tiorcodigos');
    }
}
