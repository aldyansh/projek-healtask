<?php

use App\Http\Controllers\ActivityRecommendationController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('beranda');
    Route::get('/tugas', [TaskController::class, 'index'])->name('tugas.index');
    Route::post('/tugas', [TaskController::class, 'store'])->name('tugas.store');
    Route::put('/tugas/{task}', [TaskController::class, 'update'])->name('tugas.update');
    Route::patch('/tugas/{task}/status', [TaskController::class, 'updateStatus'])->name('tugas.status');
    Route::delete('/tugas/{task}', [TaskController::class, 'destroy'])->name('tugas.destroy');
    Route::get('/aktivitas', [ActivityRecommendationController::class, 'index'])->name('aktivitas.index');
    Route::post('/aktivitas/kalender', [ActivityRecommendationController::class, 'schedule'])->name('aktivitas.kalender');
    Route::get('/kesehatan', [HealthController::class, 'index'])->name('kesehatan.index');
    Route::patch('/kesehatan/pengingat', [HealthController::class, 'updateReminders'])->name('kesehatan.pengingat');
    Route::post('/kesehatan/air', [HealthController::class, 'updateWater'])->name('kesehatan.air');
    Route::post('/kesehatan/aktivitas', [HealthController::class, 'updateActivity'])->name('kesehatan.aktivitas');
    Route::view('/profil', 'pages.profile')->name('profil.show');
});

require __DIR__.'/auth.php';
