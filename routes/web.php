<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\TacheController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin uniquement
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('clients', ClientController::class);
    Route::resource('projets', ProjetController::class);
    Route::resource('taches', TacheController::class)->parameters(['taches' => 'tache']);
});

// Architecte
Route::middleware(['auth', 'role:architecte'])->group(function () {
    Route::get('/architecte/dashboard', function () {
        return view('architecte.dashboard');
    })->name('architecte.dashboard');
    Route::get('/architecte/projets', [ProjetController::class, 'index'])->name('architecte.projets');
    Route::get('/architecte/taches', [TacheController::class, 'index'])->name('architecte.taches');
    Route::patch('/architecte/taches/{tache}', [TacheController::class, 'update'])->name('architecte.taches.update');
});

// Assistant
Route::middleware(['auth', 'role:assistant'])->group(function () {
    Route::get('/assistant/dashboard', function () {
        return view('assistant.dashboard');
    })->name('assistant.dashboard');
    Route::get('/assistant/projets', [ProjetController::class, 'index'])->name('assistant.projets');
    Route::get('/assistant/taches', [TacheController::class, 'index'])->name('assistant.taches');
});

require __DIR__.'/auth.php';