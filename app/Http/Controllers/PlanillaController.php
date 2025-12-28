<?php

namespace App\Http\Controllers;

use App\Models\Planilla;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class PlanillaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $planillasHoy = Planilla::where('fecha_ingresado', now()->format('Y-m-d'))->get();
        $planillaUltimo = Planilla::latest()->first();
        $diaUltimo = $planillaUltimo 
        ? $planillaUltimo->fecha_ingresado->format('Y-m-d') : now()->format('Y-m-d');
        return view('ingreso.registrar', compact('planillasHoy', 'diaUltimo'));
    }

    public function buscar(Request $request){
        $planillasDia = Planilla::where('fecha_ingresado', $request->fecha)->get();
        return view('ingreso.registrar', compact('planillasDia'));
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
        $cliente = new Planilla();
        $cliente->fecha_ingresado = $request->fecha_ingresado;
        $cliente->pieza = $request->pieza;
        $cliente->entrada = $request->entrada;
        $cliente->salida = $request->salida;
        $cliente->ac = $request->has('ac');
        $cliente->precio = $request->precio;
        $cliente->save();
        return redirect()->route('planilla.index')->with('Mensaje','cliente guardado con exito');
    }

    /**
     * Display the specified resource.
     */
    public function show(Planilla $planilla)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Planilla $planilla)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Planilla $planilla)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Planilla $planilla)
    {
        //
    }
}
