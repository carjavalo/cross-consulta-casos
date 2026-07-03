<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordenempresa extends Model
{
    protected $table = 'ordenempresa';
    protected $primaryKey = 'ordenumeros';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ordenumeros', 'contidentis', 'priocodigos', 'tiorcodigos',
        'evencodigos', 'causcodigos', 'orgacodigos', 'merecodigos',
        'locacodigos', 'oremradicas', 'oremsolucios', 'infrcodigos',
        'paciindentis', 'sesocodigos', 'couscodigos', 'ipsecodigos',
    ];

    public function orden()
    {
        return $this->belongsTo(Orden::class, 'ordenumeros', 'ordenumeros');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciindentis', 'paciindentis');
    }

    public function segurisocial()
    {
        return $this->belongsTo(Segurisocial::class, 'sesocodigos', 'sesocodigos');
    }

    public function condiusuario()
    {
        return $this->belongsTo(Condiusuario::class, 'couscodigos', 'couscodigos');
    }

    public function ipsservicio()
    {
        return $this->belongsTo(Ipsservicio::class, 'ipsecodigos', 'ipsecodigos');
    }

    public function localizacion()
    {
        return $this->belongsTo(Localizacion::class, 'locacodigos', 'locacodigos');
    }

    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class, 'orgacodigos', 'orgacodigos');
    }

    public function mediorecepcion()
    {
        return $this->belongsTo(Mediorecepcion::class, 'merecodigos', 'merecodigos');
    }

    public function infractor()
    {
        return $this->belongsTo(Infractor::class, 'infrcodigos', 'infrcodigos');
    }
}
