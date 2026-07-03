<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anexo extends Model
{
    protected $table = 'anexos';

    protected $fillable = ['ordenumeros', 'anexnombarch', 'anexrutaarch'];

    public function orden()
    {
        return $this->belongsTo(Orden::class, 'ordenumeros', 'ordenumeros');
    }
}
