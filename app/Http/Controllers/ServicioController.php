<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Symfony\Component\Clock\now;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $serviciosHoy = Servicio::where('fecha_pagado', now()->format('Y-m-d'))->get();
        return view('servicio.registrar', compact('serviciosHoy'));
    }

    public function buscar(Request $request){
        if(!$request->mes){
            return view('servicio.mostrar', ['servicioTotal'=>0, 'servicioMes'=>collect()]);
        }
        $mes = Servicio::where('fecha_pagado', 'like', $request->mes . '%');
        $servicioMes = $mes->get(); 
        $servicioTotal = $mes->sum('precio');
        return view('servicio.mostrar', compact('servicioMes', 'servicioTotal'));
    }
  
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $servicio = new Servicio();
        $servicio->nombre = $request->nombre;
        $servicio->precio = $request->precio;
        $servicio->fecha_pagado = $request->fecha;
        $servicio->save();
        return redirect()->route('servicio.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Servicio $servicio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Servicio $servicio)
    {
        return view('servicio.editar', compact('servicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Servicio $servicio)
    {
        $servicio->fecha_pagado = $request->fecha;
        $servicio->nombre = $request->nombre;
        $servicio->precio = $request->precio;
        $servicio->save();
        return redirect()->route('servicio.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Servicio $servicio)
    {
        //
    }
}
