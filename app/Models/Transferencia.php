<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transferencia extends Model
{
    protected $table = 'transferencia';

    protected $fillable = ['actacodigos', 'orgacodigos', 'trtafechan', 'trtaobservas'];

    protected $casts = ['trtafechan' => 'datetime'];

    public function acta()
    {
        return $this->belongsTo(Acta::class, 'actacodigos', 'actacodigos');
    }

    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class, 'orgacodigos', 'orgacodigos');
    }
}
