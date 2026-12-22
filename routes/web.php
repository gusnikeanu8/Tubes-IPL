<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HrdDashboardController;
use App\Http\Controllers\KeuanganDashboardController;
use App\Http\Controllers\KeuanganPembayaranController;
use App\Http\Controllers\KeuanganPerhitunganController;
use App\Http\Controllers\PensiunanDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:login')
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'redirect'])
        ->name('dashboard');

    Route::get('/dashboard/hrd', [HrdDashboardController::class, 'dashboard'])
        ->middleware('role:hrd')
        ->name('dashboard.hrd');

    Route::middleware('role:keuangan')->group(function () {
        Route::get('/dashboard/keuangan', [KeuanganDashboardController::class, 'index'])
            ->name('dashboard.keuangan');

        Route::get('/keuangan/perhitungan', [KeuanganPerhitunganController::class, 'index'])
            ->name('keuangan.perhitungan');

        Route::post('/keuangan/perhitungan', [KeuanganPerhitunganController::class, 'store'])
            ->name('keuangan.perhitungan.store');

        Route::get('/keuangan/pembayaran', [KeuanganPembayaranController::class, 'index'])
            ->name('keuangan.pembayaran');

        Route::get('/keuangan/pembayaran/buat', [KeuanganPembayaranController::class, 'create'])
            ->name('keuangan.pembayaran.create');

        Route::post('/keuangan/pembayaran', [KeuanganPembayaranController::class, 'store'])
            ->name('keuangan.pembayaran.store');

        Route::get('/keuangan/pembayaran/{id}', [KeuanganPembayaranController::class, 'show'])
            ->whereNumber('id')
            ->name('keuangan.pembayaran.show');

        Route::post('/keuangan/pembayaran/{id}/status', [KeuanganPembayaranController::class, 'updateStatus'])
            ->whereNumber('id')
            ->name('keuangan.pembayaran.status');

        Route::get('/keuangan/rekening', [KeuanganDashboardController::class, 'rekening'])
            ->name('keuangan.rekening');

        Route::get('/keuangan/laporan', [KeuanganPembayaranController::class, 'laporan'])
            ->name('keuangan.laporan');

        Route::get('/keuangan/rekap/export-xlsx', [KeuanganPembayaranController::class, 'exportXlsx'])
            ->name('keuangan.rekap.export-xlsx');
    });

    Route::middleware('role:pensiunan')->group(function () {
        Route::get('/dashboard/pensiunan', [PensiunanDashboardController::class, 'index'])
            ->name('dashboard.pensiunan');

        Route::get('/pensiunan/perhitungan', [PensiunanDashboardController::class, 'perhitungan'])
            ->name('pensiunan.perhitungan');

        Route::get('/pensiunan/histori', [PensiunanDashboardController::class, 'histori'])
            ->name('pensiunan.histori');

        Route::get('/pensiunan/histori/{id}', [PensiunanDashboardController::class, 'showHistori'])
            ->whereNumber('id')
            ->name('pensiunan.histori.show');

        Route::get('/pensiunan/profil', [PensiunanDashboardController::class, 'profil'])
            ->name('pensiunan.profil');
    });

    Route::middleware('role:hrd')->prefix('hrd')->name('hrd.')->group(function () {
        Route::get('/pensiunan', [HrdDashboardController::class, 'pensiunan'])
            ->name('pensiunan.index');
        Route::post('/pensiunan', [HrdDashboardController::class, 'storePensiunan'])
            ->name('pensiunan.store');
        Route::patch('/pensiunan/{nip}', [HrdDashboardController::class, 'updatePensiunan'])
            ->name('pensiunan.update');
        Route::patch('/pensiunan/{nip}/status', [HrdDashboardController::class, 'updateStatus'])
            ->name('pensiunan.status');
        Route::delete('/pensiunan/{nip}', [HrdDashboardController::class, 'destroyPensiunan'])
            ->name('pensiunan.destroy');

        Route::get('/rekening', [HrdDashboardController::class, 'rekening'])
            ->name('rekening.index');
        Route::patch('/rekening/{nip}', [HrdDashboardController::class, 'updateRekening'])
            ->name('rekening.update');
    });
});

require __DIR__.'/frontend_preview.php';
