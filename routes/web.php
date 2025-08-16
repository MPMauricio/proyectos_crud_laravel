<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('proyectos/reporte', [ProyectoController::class, 'generarReporte'])->name('proyectos.reporte');

Route::resource('proyectos', ProyectoController::class);
