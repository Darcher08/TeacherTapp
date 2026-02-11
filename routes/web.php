<?php

use App\Http\Controllers\EscuelaController;
use App\Http\Controllers\PeriodoAcademicoController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\CriterioEvaluacionController;
use App\Http\Controllers\EsquemaEvaluacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//genera automaticamente todas las rutas basicas necesarias 'resource'
//Rutas para Escuela 
Route::resource('escuelas', EscuelaController::class);
//Rutas de Periodos academicos
Route::resource('periodos', PeriodoAcademicoController::class);
//ruta para activar un periodo
Route::patch('periodos/{periodo}/activar', [PeriodoAcademicoController::class, 'activar'])
    ->name('periodos.activar');

//Ruta para grupos
Route::resource('grupos', GrupoController::class);
//Ruta para Esquema de evaluaciones
Route::resource('criterios', CriterioEvaluacionController::class);
//Ruta para Criterio de evaluaciones
Route::resource('esquemas_evaluacion', EsquemaEvaluacionController::class);