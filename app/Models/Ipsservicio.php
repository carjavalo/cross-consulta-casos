<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ipsservicio extends Model
{
    protected $table = 'ipsservicio';
    protected $primaryKey = 'ipsecodigos';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['ipsecodigos', 'ipsenombres'];
}
