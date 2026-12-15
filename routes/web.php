<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,registration')->group(function () {
        Route::get('/laporan/pendaftaran', [ReportController::class, 'index'])
            ->name('laporan.pendaftaran.index');

        Route::resource('pasien', PatientController::class);
        Route::patch('/pendaftaran/{pendaftaran}/mulai-pemeriksaan',
            [RegistrationController::class, 'start']
        )->name('pendaftaran.start');

        Route::patch('/pendaftaran/{pendaftaran}/selesaikan-pemeriksaan',
            [RegistrationController::class, 'complete']
        )->name('pendaftaran.complete');

        Route::resource('pendaftaran', RegistrationController::class)
            ->parameters(['pendaftaran' => 'pendaftaran'])
            ->except(['show']);

        Route::get('/laporan', [ReportController::class, 'index'])
            ->name('laporan.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('dokter', DoctorController::class)
            ->parameters(['dokter' => 'dokter'])
            ->only(['index', 'create', 'store', 'edit', 'update']);

        Route::resource('poli', PoliController::class);
    });

    Route::middleware('role:admin,doctor')->group(function () {
        Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
        Route::get('/jadwal/{hari}', [ScheduleController::class, 'show'])->name('jadwal.show');
    });
});
