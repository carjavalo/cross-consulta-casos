<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actaempresa extends Model
{
    protected $table = 'actaempresa';
    protected $primaryKey = 'acemnumeros';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'acemnumeros', 'actacodigos', 'esaccodigos',
        'acemfeccren', 'acemfecaten', 'acemhorainn', 'acemhorafin',
        'orgacodigos', 'acemusuars', 'acemobservas', 'acemradicas', 'acemactivas',
    ];

    protected $casts = [
        'acemfeccren' => 'datetime',
        'acemfecaten' => 'datetime',
    ];

    public function acta()
    {
        return $this->belongsTo(Acta::class, 'actacodigos', 'actacodigos');
    }

    public function estadoacta()
    {
        return $this->belongsTo(Estadoacta::class, 'esaccodigos', 'esaccodigos');
    }

    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class, 'orgacodigos', 'orgacodigos');
    }

    public function actividades()
    {
        return $this->belongsToMany(
            Actividad::class,
            'activiact',
            'acemnumeros',
            'acticodigos',
            'acemnumeros',
            'acticodigos'
        );
    }

    public function archivos()
    {
        return $this->hasMany(Archivo::class, 'archrelacion', 'acemnumeros')
            ->where('archtipo', 'atencion');
    }
}
