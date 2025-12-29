<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InsumoController extends Controller
{
    /** 
     * Display a listing of the resource.
     */
    public function index()
    {
        $insumosHoy = Insumo::where('fecha_pagado', now()->format('Y-m-d'))->get();
        $cantidadTotal = Insumo::where('fecha_pagado', now()->format('Y-m-d'))->sum(DB::raw('precio * cantidad'));
        return view('insumo.registrar', compact('insumosHoy', 'cantidadTotal'));
    }

    public function buscar(Request $request){
        if(!$request->mes){
            return view('insumo.mostrar', ['insumosTotal'=>0, 'insumosMes'=>collect()]);
        }

        $query = Insumo::where('fecha_pagado', 'like', $request->mes . '%');
        $insumosTotal = $query->sum(DB::raw('precio * cantidad'));
        $insumosMes = $query->get();
        return view('insumo.mostrar', compact('insumosTotal', 'insumosMes'));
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
        $insumoDia = new Insumo();
        $insumoDia->fecha_pagado = $request->fecha;
        $insumoDia->nombre = $request->nombre;
        $insumoDia->cantidad = $request->cantidad;
        $insumoDia->precio = $request->precio;
        $insumoDia->save();
        return redirect()->route('insumo.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Insumo $insumo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Insumo $insumo)
    {
        return view('insumo.editar', compact('insumo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Insumo $insumo)
    {
        $insumo->fecha_pagado = $request->fecha;
        $insumo->nombre = $request->nombre;
        $insumo->cantidad = $request->cantidad;
        $insumo->precio = $request->precio;
        $insumo->save();
        return redirect()->route('insumo.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Insumo $insumo)
    {
        $insumo->delete();
        return redirect()->route('insumo.index');
    }
}
