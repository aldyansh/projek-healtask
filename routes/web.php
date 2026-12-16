<?php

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
    Route::view('/kesehatan', 'pages.health')->name('kesehatan.index');
    Route::view('/profil', 'pages.profile')->name('profil.show');
});

require __DIR__.'/auth.php';
