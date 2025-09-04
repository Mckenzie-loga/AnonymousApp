<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Welcome page - public
Route::get('/', function () {
    return view('welcome');
});

// Dashboard & Reports - requires auth
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard listing reports
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');

    // Create new report
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes
require __DIR__.'/auth.php';
