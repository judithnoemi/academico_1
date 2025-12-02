<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

use App\Http\Controllers\TurnoController;

Route::resource('turnos', TurnoController::class);
Route::get('/turnos/{turno}/edit', [TurnoController::class, 'edit'])->name('turnos.edit');
Route::delete('/turnos/{turno}', [TurnoController::class, 'destroy'])->name('turnos.destroy');


use App\Http\Controllers\CarreraController;

Route::resource('carreras', CarreraController::class);
Route::get('/carreras/{carrera}/edit', [CarreraController::class, 'edit'])->name('carreras.edit');
Route::delete('/carreras/{carrera}', [CarreraController::class, 'destroy'])->name('carreras.destroy');

use App\Http\Controllers\EstudianteController;

Route::resource('estudiantes', EstudianteController::class);
Route::get('/estudiantes/{estudiante}/edit', [EstudianteController::class, 'edit'])->name('estudiantes.edit');
Route::delete('/estudiantes/{estudiante}', [EstudianteController::class, 'destroy'])->name('estudiantes.destroy');

use App\Http\Controllers\InscripcionController;

Route::resource('inscripciones', InscripcionController::class);
Route::get('/inscripciones/{inscripcion}/edit', [InscripcionController::class, 'edit'])->name('inscripciones.edit');
Route::delete('/inscripciones/{inscripcion}', [InscripcionController::class, 'destroy'])->name('inscripciones.destroy');

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



require __DIR__.'/settings.php';
