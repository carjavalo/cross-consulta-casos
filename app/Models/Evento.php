<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'evento';
    protected $primaryKey = ['tiorcodigos', 'evencodigos'];
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['tiorcodigos', 'evencodigos', 'evennombres'];

    public function tipoorden()
    {
        return $this->belongsTo(Tipoorden::class, 'tiorcodigos', 'tiorcodigos');
    }

    public function causas()
    {
        return $this->hasMany(Causa::class, ['tiorcodigos', 'evencodigos'], ['tiorcodigos', 'evencodigos']);
    }
}
