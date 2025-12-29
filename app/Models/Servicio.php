<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $fillable = [
        'nombre',
        'precio',
        'fecha_pagado'
    ];
    protected $casts = [
        'fecha_pagado' => 'date',
    ];
}
 