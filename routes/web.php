<?php

use App\Http\Controllers\CasoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('casos.index');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

// Consulta pública de casos (acceso restringido a nivel de red/VPN del hospital).
// Consulta la base de datos CROSS en tiempo real; NO son datos de prueba.
Route::get('casos', [CasoController::class, 'index'])->name('casos.index');
Route::get('casos/{ordenumeros}', [CasoController::class, 'show'])->name('casos.show');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
