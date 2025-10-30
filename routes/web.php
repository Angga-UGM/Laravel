<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\Beranda::class, 'index'])->name('Beranda');

//group khusus admin
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::middleware(['auth','is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']) -> name('dashboard');
        // bisa untuk menambah route lainnya khusus admin di sini
    });
});

Route::get('/DataDiri', [App\Http\Controllers\DataDiri::class, 'index'])->name('DataDiri');

// PERBAIKI INI:
Route::resource('Aktivitas', App\Http\Controllers\AktivitasController::class)->names([
    'index' => 'Aktivitas',
    'create' => 'Aktivitas.create',
    'store' => 'Aktivitas.store',
    'edit' => 'Aktivitas.edit',
    'update' => 'Aktivitas.update',
    'destroy' => 'Aktivitas.destroy',
]);

Route::get('/Kontak', [App\Http\Controllers\Kontak::class, 'index'])->name('Kontak');
Route::post('/Kontak/Kirim', [App\Http\Controllers\Kontak::class, 'kirim'])->name('Kontak.kirim');
