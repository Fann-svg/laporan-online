<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Masyarakat\ReportController as MasyarakatReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware(['masyarakat'])->prefix('masyarakat')->name('masyarakat.')->group(function () {
        Route::resource('reports', MasyarakatReportController::class)
            ->only(['index', 'create', 'store', 'show']);
    });

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('reports', AdminReportController::class)
            ->only(['index', 'show', 'update']);

        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
