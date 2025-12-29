<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insumo extends Model
{
    protected $fillable = [
        'nombre',
        'cantidad',
        'precio',
        'fecha_pagado'
    ];
    protected $casts = [
        'fecha_pagado' => 'date',
    ];
}
