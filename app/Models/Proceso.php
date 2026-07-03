<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    protected $table = 'proceso';
    protected $primaryKey = 'proccodigos';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['proccodigos', 'procnombres', 'orgacodigos'];

    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class, 'orgacodigos', 'orgacodigos');
    }
}
