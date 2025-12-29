<?php

namespace App\Http\Controllers;

use App\Models\Planilla;
use Illuminate\Http\Request;
use App\Models\Insumo;
use App\Models\Servicio;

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
        $cantidadTotal = Planilla::where('fecha_ingresado', $request->fecha)->sum('precio');
        return view('ingreso.mostrar', compact('planillasDia', 'cantidadTotal'));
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
        return view('ingreso.editar', compact('planilla'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Planilla $planilla)
    {
        $planilla->pieza = $request->pieza;
        $planilla->fecha_ingresado = $request->fecha;
        $planilla->entrada = $request->entrada;
        $planilla->salida = $request->salida;
        $planilla->precio = $request->precio;
        $planilla->ac = $request->has('ac');
        $planilla->save();

        return redirect()->route('planilla.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Planilla $planilla)
    {
        $planilla->delete();
        return redirect()->route('planilla.index');
    }


    // para los reportes:
    public function reporte(Request $request)
    {
        // 1. Obtener mes y año
        $mesAnio = $request->input('mes', now()->format('Y-m'));
        $fecha = \Carbon\Carbon::parse($mesAnio);
        $diasDelMes = $fecha->daysInMonth;

        // 2. Consultas
        $planillas = Planilla::whereYear('fecha_ingresado', $fecha->year)
                            ->whereMonth('fecha_ingresado', $fecha->month)->get();

        $insumos = Insumo::whereYear('fecha_pagado', $fecha->year)
                        ->whereMonth('fecha_pagado', $fecha->month)->get();

        $servicios = Servicio::whereYear('fecha_pagado', $fecha->year)
                            ->whereMonth('fecha_pagado', $fecha->month)->get();

        // 3. Cálculos
        $cantClientes = $planillas->count();
        $clientesAC = $planillas->where('ac', true)->count(); // Conteo de AC
        $promedioClientes = $cantClientes / $diasDelMes;

        $dineroTotal = $planillas->sum('precio');
        $promedioDinero = $dineroTotal / $diasDelMes;

        $totalInsumos = $insumos->sum(fn($i) => $i->precio * $i->cantidad);
        $totalServicios = $servicios->sum('precio');

        $gananciaTotal = $dineroTotal - ($totalInsumos + $totalServicios);

        return view('reporte.mostrar', compact(
            'cantClientes', 'clientesAC', 'promedioClientes', 'dineroTotal', 
            'promedioDinero', 'totalInsumos', 'totalServicios', 
            'gananciaTotal', 'mesAnio'
        ));
    }
}
