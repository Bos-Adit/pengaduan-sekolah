<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\AspirationController as AdminAspiration;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\AspirationController as StudentAspiration;

Route::get('/', function () {
    return view('welcome');
});

// ✅ Route Profile (DARI BREEZE)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Route default /dashboard (redirect berdasarkan role)
Route::middleware(['auth'])->get('/dashboard', function() {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    if (auth()->user()->role === 'siswa') {
        return redirect()->route('student.dashboard');
    }
    
    return redirect('/');
})->name('dashboard');

Route::middleware(['auth'])->group(function () {
    
    // =====================
    // ROUTE ADMIN
    // =====================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::get('/aspirations', [AdminAspiration::class, 'index'])->name('aspirations.index');
        Route::get('/aspirations/{aspiration}', [AdminAspiration::class, 'show'])->name('aspirations.show');
        Route::post('/aspirations/{aspiration}/status', [AdminAspiration::class, 'updateStatus'])->name('aspirations.status');
        Route::post('/categories', [AdminCategory::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [AdminCategory::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminCategory::class, 'destroy'])->name('categories.destroy');
    });

    // =====================
    // ROUTE SISWA
    // =====================
    Route::middleware(['role:siswa'])->prefix('siswa')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
        Route::get('/aspirations/create', [StudentAspiration::class, 'create'])->name('aspirations.create');
        Route::post('/aspirations', [StudentAspiration::class, 'store'])->name('aspirations.store');
        Route::get('/aspirations/{aspiration}', [StudentAspiration::class, 'show'])->name('aspirations.show');
    });
});

require __DIR__.'/auth.php';
