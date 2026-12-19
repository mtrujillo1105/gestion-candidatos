<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidatoController;
use App\Http\Controllers\EntrevistaController;
use App\Http\Controllers\TrabajoController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [CandidatoController::class, 'index']);

    Route::get('/trabajos', [TrabajoController::class, 'index'])->name('trabajos.index');
    Route::get('/trabajos/create', [TrabajoController::class, 'create'])->name('trabajos.create');
    Route::post('/trabajos', [TrabajoController::class, 'store'])->name('trabajos.store');
    Route::get('/trabajos/{trabajo}/edit', [TrabajoController::class, 'edit'])->name('trabajos.edit');
    Route::put('/trabajos/{trabajo}', [TrabajoController::class, 'update'])->name('trabajos.update');
    Route::delete('/trabajos/{trabajo}', [TrabajoController::class, 'destroy'])->name('trabajos.destroy');
    Route::get('/trabajos/{trabajo}', [TrabajoController::class, 'show'])->name('trabajos.show');
    Route::delete('/trabajos/{trabajo}/candidatos/{candidato}', [TrabajoController::class, 'destroyCandidato'])->name('trabajos.candidatos.destroy');

    Route::get('/candidates', [CandidatoController::class, 'index'])->name('candidates');
    Route::get('/candidates/create', [CandidatoController::class, 'create'])->name('candidates.create');
    Route::post('/candidates', [CandidatoController::class, 'store'])->name('candidates.store');
    Route::get('/candidates/{candidato}/edit', [CandidatoController::class, 'edit'])->name('candidates.edit');
    Route::put('/candidates/{candidato}', [CandidatoController::class, 'update'])->name('candidates.update');
    Route::delete('/candidates/{candidato}', [CandidatoController::class, 'destroy'])->name('candidates.destroy');
    Route::post('/candidates/bulk-add-to-trabajo', [CandidatoController::class, 'bulkAddToTrabajo'])->name('candidates.bulk-add-to-trabajo');

    Route::get('/calendar', [CandidatoController::class, 'calendar'])->name('calendar');

    Route::get('/trabajo-candidatos/{aplicacion}/interviews', [EntrevistaController::class, 'index'])->name('interviews.index');
    Route::get('/trabajo-candidatos/{aplicacion}/interviews/create', [EntrevistaController::class, 'create'])->name('interviews.create');
    Route::post('/trabajo-candidatos/{aplicacion}/interviews', [EntrevistaController::class, 'store'])->name('interviews.store');
    Route::get('/trabajo-candidatos/{aplicacion}/interviews/{seguimiento}/edit', [EntrevistaController::class, 'edit'])->name('interviews.edit');
    Route::put('/trabajo-candidatos/{aplicacion}/interviews/{seguimiento}', [EntrevistaController::class, 'update'])->name('interviews.update');
    Route::delete('/trabajo-candidatos/{aplicacion}/interviews/{seguimiento}', [EntrevistaController::class, 'destroy'])->name('interviews.destroy');
});
