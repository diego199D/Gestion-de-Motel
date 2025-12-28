<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planilla extends Model
{
    protected $fillable =[
        'pieza',
        'entrada',
        'salida',
        'ac',
        'precio',
        'fecha_ingresado'
    ];

    protected $casts = [
        'entrada' => 'datetime',
        'salida' => 'datetime',
        'fecha_ingresado' => 'date'
    ];
}
