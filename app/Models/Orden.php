<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    protected $table = 'orden';
    protected $primaryKey = 'ordenumeros';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ordenumeros', 'proccodigos', 'ordesitiejes', 'usuacodigos',
        'ordeestaacs', 'ordeestaans', 'ordeobservs',
        'ordefecingd', 'ordefecregd', 'ordefecvend', 'ordefecfinad', 'ordefecentn',
        'oremnumsegs',
    ];

    protected $casts = [
        'ordefecingd' => 'datetime',
        'ordefecregd' => 'datetime',
        'ordefecvend' => 'datetime',
        'ordefecfinad' => 'datetime',
        'ordefecentn' => 'datetime',
    ];

    public function proceso()
    {
        return $this->belongsTo(Proceso::class, 'proccodigos', 'proccodigos');
    }

    public function areaCausante()
    {
        return $this->belongsTo(Organizacion::class, 'ordesitiejes', 'orgacodigos');
    }

    public function ordenempresa()
    {
        return $this->hasOne(Ordenempresa::class, 'ordenumeros', 'ordenumeros');
    }

    public function actas()
    {
        return $this->hasMany(Acta::class, 'ordenumeros', 'ordenumeros');
    }

    public function anexos()
    {
        return $this->hasMany(Anexo::class, 'ordenumeros', 'ordenumeros');
    }
}
