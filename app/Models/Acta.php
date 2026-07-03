<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acta extends Model
{
    protected $table = 'acta';
    protected $primaryKey = 'actacodigos';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'actacodigos', 'ordenumeros', 'tarecodigos', 'actaestacts',
        'actafechingn', 'actafechinin', 'actafechvenn',
        'usuacodigos', 'orgacodigos', 'actaactivas',
    ];

    protected $casts = [
        'actafechingn' => 'datetime',
        'actafechinin' => 'datetime',
        'actafechvenn' => 'datetime',
    ];

    public function orden()
    {
        return $this->belongsTo(Orden::class, 'ordenumeros', 'ordenumeros');
    }

    public function tarea()
    {
        return $this->belongsTo(Tarea::class, 'tarecodigos', 'tarecodigos');
    }

    public function estadoacta()
    {
        return $this->belongsTo(Estadoacta::class, 'actaestacts', 'esaccodigos');
    }

    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class, 'orgacodigos', 'orgacodigos');
    }

    public function actaempresas()
    {
        return $this->hasMany(Actaempresa::class, 'actacodigos', 'actacodigos');
    }

    public function transferencias()
    {
        return $this->hasMany(Transferencia::class, 'actacodigos', 'actacodigos');
    }
}
