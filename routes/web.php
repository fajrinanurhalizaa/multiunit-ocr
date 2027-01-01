<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Petugas\VerifikasiSantriController;
use App\Http\Controllers\Santri\PendaftaranController;
use App\Http\Controllers\UnitPendidikanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'index']);
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.post');

    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'verifyNotice'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/datatable', [DashboardController::class, 'datatable'])->name('datatable');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile/forgot-password', [DashboardController::class, 'sendResetPasswordLink'])
        ->middleware('throttle:6,1')
        ->name('profile.forgot-password');

    Route::middleware('role:admin_yayasan')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/profile', [DashboardController::class, 'adminProfile'])->name('profile');
        Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

        Route::get('/petugas', [UserController::class, 'petugasIndex'])->name('petugas.index');
        Route::post('/petugas', [UserController::class, 'storePetugas'])->name('petugas.store');
        Route::put('/petugas/{user}', [UserController::class, 'updatePetugas'])->name('petugas.update');
        Route::delete('/petugas/{user}', [UserController::class, 'destroyPetugas'])->name('petugas.destroy');

        Route::get('/santri', [UserController::class, 'santriIndex'])->name('santri.index');
        Route::post('/santri', [UserController::class, 'storeSantri'])->name('santri.store');
        Route::get('/santri/{user}', [UserController::class, 'showSantri'])->name('santri.show');
        Route::delete('/santri/{user}', [UserController::class, 'destroySantri'])->name('santri.destroy');

        Route::get('/unit-pendidikan', [UnitPendidikanController::class, 'index'])->name('unit-pendidikan.index');
        Route::post('/unit-pendidikan', [UnitPendidikanController::class, 'store'])->name('unit-pendidikan.store');
        Route::put('/unit-pendidikan/{unitPendidikan}', [UnitPendidikanController::class, 'update'])->name('unit-pendidikan.update');
        Route::delete('/unit-pendidikan/{unitPendidikan}', [UnitPendidikanController::class, 'destroy'])->name('unit-pendidikan.destroy');
    });

    Route::middleware('role:petugas_unit')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'petugasDashboard'])->name('dashboard');
        Route::get('/santri', [VerifikasiSantriController::class, 'index'])->name('santri.index');
        Route::get('/santri/{calonSantri}', [VerifikasiSantriController::class, 'show'])->name('santri.show');
        Route::post('/santri/{calonSantri}/verifikasi', [VerifikasiSantriController::class, 'verifikasi'])->name('santri.verifikasi');
        Route::get('/profile', [DashboardController::class, 'petugasProfile'])->name('profile');
        Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    });

    Route::middleware('role:santri')->prefix('santri')->name('santri.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'santriDashboard'])->name('dashboard');
        Route::get('/profile', [PendaftaranController::class, 'index'])->name('profile');
        Route::get('/profile/unit', [PendaftaranController::class, 'step1'])->name('pendaftaran.step1');
        Route::post('/profile/unit', [PendaftaranController::class, 'storeStep1'])->name('pendaftaran.step1.store');
        Route::get('/profile/biodata', [PendaftaranController::class, 'step2'])->name('pendaftaran.step2');
        Route::post('/profile/biodata', [PendaftaranController::class, 'storeStep2'])->name('pendaftaran.step2.store');
        Route::get('/profile/status', [PendaftaranController::class, 'step4'])->name('pendaftaran.step4');
        Route::get('/ubah-password', [DashboardController::class, 'santriPassword'])->name('password');
        Route::post('/ubah-password', [DashboardController::class, 'updateSantriPassword'])->name('password.update');
    });
});
