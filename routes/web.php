<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/asignaturas/crear', [AsignaturaController::class, 'crear']);
Route::get('/asignaturas/listar', [AsignaturaController::class, 'listar']);

Route::get('/asignaturas', function () {
    $asignaturas = \App\Models\Asignatura::all();
    return view('asignaturas.index', compact('asignaturas'));
});

