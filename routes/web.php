<?php
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\PlanillaController;
use App\Http\Controllers\ServicioController;
use App\Models\Servicio;
use Illuminate\Support\Facades\Route;

Route::post('/planilla/crear', [PlanillaController::class, 'store'])->name('planilla.store');
Route::get('/planilla/busqueda', [PlanillaController::class, 'buscar'])->name('planilla.buscar');
Route::get('/', [PlanillaController::class, 'index'])->name('planilla.index');
Route::get('/planilla/editar/{planilla}', [PlanillaController::class, 'edit'])->name('planilla.editar');
Route::put('/planilla/update/{planilla}', [PlanillaController::class, 'update'])->name('planilla.update');
Route::delete('/planilla/delete/{planilla}', [PlanillaController::class, 'destroy'])->name('planilla.delete');

 
Route::post('/insumo/crear', [InsumoController::class, 'store'])->name('insumo.store');
Route::get('/insumo', [InsumoController::class, 'index'])->name('insumo.index');
Route::get('/insumo/busqueda', [InsumoController::class, 'buscar'])->name('insumo.buscar');
Route::get('/insumo/editar/{insumo}', [InsumoController::class, 'edit'])->name('insumo.editar');
Route::put('/insumo/update/{insumo}', [InsumoController::class, 'update'])->name('insumo.update');
Route::delete('/insumo/delete/{insumo}', [InsumoController::class, 'destroy'])->name('insumo.delete');



Route::post('/servicio/crear', [ServicioController::class, 'store'])->name('servicio.store');
Route::get('/servicio', [ServicioController::class, 'index'])->name('servicio.index');
Route::get('/servicio/busqueda', [ServicioController::class, 'buscar'])->name('servicio.buscar');
Route::get('/servicio/editar/{servicio}', [ServicioController::class, 'edit'])->name('servicio.editar');
Route::put('/servicio/update/{servicio}', [ServicioController::class, 'update'])->name('servicio.update');
Route::delete('/servicio/delete/{servicio}', [ServicioController::class, 'destroy'])->name('servicio.delete');

//reportes
Route::get('/reporte', [PlanillaController::class, 'reporte'])->name('reporte');