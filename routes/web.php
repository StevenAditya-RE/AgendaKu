<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('agendas.index');
});

// Login dan logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman publik
Route::get('/agendas', [AgendaController::class, 'index'])
    ->name('agendas.index');

// Halaman Tentang
Route::view('/tentang', 'pages.tentang')
    ->name('tentang');

// Halaman Profil
Route::view('/profil', 'pages.profil')
    ->name('profil');

// Semua halaman dan fitur khusus admin
Route::middleware('auth')->group(function () {

    // Halaman kelola agenda
    Route::get('/admin/agendas', [AgendaController::class, 'manage'])
        ->name('agendas.manage');

    // Cetak laporan agenda
    Route::get('/admin/agendas/print', [AgendaController::class, 'print'])
        ->name('agendas.print');

    // Form tambah agenda
    Route::get('/agendas/create', [AgendaController::class, 'create'])
        ->name('agendas.create');

    // Menyimpan agenda
    Route::post('/agendas', [AgendaController::class, 'store'])
        ->name('agendas.store');

    // Form edit agenda
    Route::get('/agendas/{agenda}/edit', [AgendaController::class, 'edit'])
        ->name('agendas.edit');

    // Memperbarui agenda
    Route::put('/agendas/{agenda}', [AgendaController::class, 'update'])
        ->name('agendas.update');

    // Menghapus agenda
    Route::delete('/agendas/{agenda}', [AgendaController::class, 'destroy'])
        ->name('agendas.destroy');
});

// Detail agenda publik
Route::get('/agendas/{agenda}', [AgendaController::class, 'show'])
    ->name('agendas.show');