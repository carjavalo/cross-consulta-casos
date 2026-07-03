<?php

use App\Http\Controllers\CasoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

// Rutas de casos sin auth (datos de prueba hardcodeados)
Route::get('casos', [CasoController::class, 'index'])->name('casos.index');
Route::get('casos/{ordenumeros}', [CasoController::class, 'show'])->name('casos.show');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
