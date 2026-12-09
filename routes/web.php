<?php

use App\Http\Controllers\MuridController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\RombelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('murids.index')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('murids.index');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('murids', MuridController::class);
    Route::resource('rombels', RombelController::class);
    Route::resource('rayons', RayonController::class);
});

require __DIR__.'/auth.php';