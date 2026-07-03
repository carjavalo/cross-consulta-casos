<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organizacion extends Model
{
    protected $table = 'organizacion';
    protected $primaryKey = 'orgacodigos';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['orgacodigos', 'organombres'];

    public function procesos()
    {
        return $this->hasMany(Proceso::class, 'orgacodigos', 'orgacodigos');
    }
}
