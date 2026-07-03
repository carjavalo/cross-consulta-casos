<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'paciente';
    protected $primaryKey = 'paciindentis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'paciindentis', 'paciprinoms', 'pacisegnoms',
        'pacipriapes', 'pacisegapes', 'pacitelefons',
        'pacinumcels', 'pacihisclis',
    ];

    public function getNombreCompletoAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->paciprinoms,
            $this->pacisegnoms,
            $this->pacipriapes,
            $this->pacisegapes,
        ])));
    }
}
