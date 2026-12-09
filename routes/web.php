<?php

use App\Http\Controllers\MuridController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\RombelController;
use App\Http\Middleware\RedirectIfNotAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::guard('admin')->check() || Auth::guard('web')->check()) {
        return redirect()->route('murids.index');
    }

    return redirect()->route('login');
});

Route::middleware('auth:web,admin')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('murids.index');
    })->name('dashboard');

    Route::resource('murids', MuridController::class);
});

Route::middleware('auth:web')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(RedirectIfNotAdmin::class)->group(function () {
    Route::resource('rombels', RombelController::class);
    Route::resource('rayons', RayonController::class);
});

require __DIR__.'/auth.php';