<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ISPController;
use App\Http\Controllers\ResourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Spintax
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/spintax/parse', [DashboardController::class, 'spintaxParse'])->name('spintax.parse');

    // ISPs Management
    Route::get('/isps', [ISPController::class, 'index'])->name('isps.index');
    Route::get('/isps/create', [ISPController::class, 'create'])->name('isps.create');
    Route::post('/isps', [ISPController::class, 'store'])->name('isps.store');
    Route::get('/isps/{isp}', [ISPController::class, 'show'])->name('isps.show');
    Route::get('/isps/{isp}/edit', [ISPController::class, 'edit'])->name('isps.edit');
    Route::put('/isps/{isp}', [ISPController::class, 'update'])->name('isps.update');
    Route::patch('/isps/{isp}/toggle', [ISPController::class, 'toggleStatus'])->name('isps.toggle-status');
    Route::delete('/isps/{isp}', [ISPController::class, 'destroy'])->name('isps.destroy');

    // Resources Repository Management
    Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
    Route::get('/resources/create', [ResourceController::class, 'create'])->name('resources.create');
    Route::post('/resources', [ResourceController::class, 'store'])->name('resources.store');
    Route::get('/resources/export', [ResourceController::class, 'export'])->name('resources.export');
    Route::get('/resources/{resource}', [ResourceController::class, 'show'])->name('resources.show');
    Route::get('/resources/{resource}/edit', [ResourceController::class, 'edit'])->name('resources.edit');
    Route::put('/resources/{resource}', [ResourceController::class, 'update'])->name('resources.update');
    Route::post('/resources/{resource}/rollback/{history}', [ResourceController::class, 'rollback'])->name('resources.rollback');
    Route::delete('/resources/{resource}', [ResourceController::class, 'destroy'])->name('resources.destroy');
});
