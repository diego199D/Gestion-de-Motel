<?php

use App\Http\Controllers\PlanillaController;
use Illuminate\Support\Facades\Route;

Route::post('/planilla/crear', [PlanillaController::class, 'store'])->name('planilla.store');
Route::get('/planilla/busqueda', [PlanillaController::class, 'buscar'])->name('planilla.buscar');
Route::get('/', [PlanillaController::class, 'index'])->name('planilla.index');
Route::put('/planilla/editar', [PlanillaController::class, 'edit'])->name('planilla.editar');


// servicio
Route::view('/servicio', 'servicio.registrar')->name('servicio.index');
Route::view('/servicio/editar', 'servicio.editar')->name('servicio.editar');
route::view('/servicio/mostrar', 'servicio.mostrar')->name('servicio.buscar');

// insumos
Route::view('/insumo', 'insumo.registrar')->name('insumo.index');
Route::view('/insumo/editar', 'insumo.editar')->name('insumo.editar');
route::view('/insumo/mostrar', 'insumo.mostrar')->name('insumo.buscar');

//reportes
Route::view('/reporte', 'reporte.mostrar')->name('reporte.index');