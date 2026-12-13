<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\SiswaController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : view('landing'))->name('landing');

Route::middleware('auth')->group(function () {
    Route::get('/home', fn () => redirect()->route('dashboard')); // jaga-jaga Laravel 10
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus admin: tambah / ubah / hapus siswa, kelas, guru.
    // Didaftarkan lebih dulu agar /siswa/create tidak ditangkap oleh rute lain.
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::resource('siswa', SiswaController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])->parameters(['siswa' => 'siswa']);
        Route::resource('kelas', KelasController::class)->except(['index', 'show'])->parameters(['kelas' => 'kelas']);
        Route::resource('guru', GuruController::class)->except(['index', 'show']);
    });

    // Admin & guru: hanya melihat (guru dibatasi ke kelasnya untuk siswa)
    Route::get('siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::get('guru', [GuruController::class, 'index'])->name('guru.index');

    // Kehadiran (guru dibatasi ke kelas yang diampu)
    Route::get('kehadiran/scan', [KehadiranController::class, 'scan'])->name('kehadiran.scan');
    Route::post('kehadiran/scan', [KehadiranController::class, 'scanStore'])->name('kehadiran.scan.store');
    Route::resource('kehadiran', KehadiranController::class)->except('show');

    // Rekap & laporan PDF
    Route::get('rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('rekap/pdf', [RekapController::class, 'pdf'])->name('rekap.pdf');
});