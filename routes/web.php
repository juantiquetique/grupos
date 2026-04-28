<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Estudiante;
use App\Http\Livewire\Grupos;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
dashboard| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cursos', function () {
    return view('cursos.index');
})->name('cursos.index');

Route::get('/curso/{id}', Estudiante::class)->name('estudiantesCurso');
Route::get('/curso/{id}/grupos', Grupos::class)->name('grupos');