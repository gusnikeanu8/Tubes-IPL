<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// =========================================================================
// STUB FRONTEND: pratinjau tampilan Divisi Keuangan & Pensiunan tanpa login.
// Backend dapat menghapus file ini setelah semua rute terhubung ke controller.
// =========================================================================
Route::prefix('preview')->name('preview.')->group(function () {
    Route::get('/keuangan', fn () => view('keuangan.dashboard'))->name('keuangan.dashboard');

    Route::get('/keuangan/perhitungan', fn () => view('keuangan.perhitungan'))->name('keuangan.perhitungan');
    Route::post('/keuangan/perhitungan', function (Request $request) {
        return redirect()
            ->route('preview.keuangan.perhitungan')
            ->withInput()
            ->with('status', 'Simulasi pratinjau: hasil perhitungan untuk NIP ' . $request->input('nip', '-') . ' siap disimpan ke perhitungan_pensiun oleh backend.');
    })->name('keuangan.perhitungan.store');

    Route::get('/keuangan/pembayaran', fn () => view('keuangan.pembayaran'))->name('keuangan.pembayaran');
    Route::get('/keuangan/pembayaran/buat', fn () => view('keuangan.buat-pembayaran'))->name('keuangan.pembayaran.create');
    Route::post('/keuangan/pembayaran', function (Request $request) {
        return redirect()
            ->route('preview.keuangan.pembayaran.create')
            ->withInput()
            ->with('status', 'Simulasi pratinjau: catatan pembayaran ' . $request->input('no_referensi', '-') . ' untuk NIP ' . $request->input('nip', '-') . ' (' . $request->input('status', 'Berhasil') . ') siap disimpan ke histori_pembayaran.');
    })->name('keuangan.pembayaran.store');

    Route::get('/keuangan/pembayaran/{id}', function (int $id) {
        $data = require resource_path('views/keuangan/partials/preview_data.php');
        $trx = collect($data['transactions'])->firstWhere('id', $id) ?? $data['transactions'][0];

        return view('keuangan.pembayaran-detail', ['trx' => $trx]);
    })->whereNumber('id')->name('keuangan.pembayaran.show');

    Route::post('/keuangan/pembayaran/{id}/status', function (Request $request, int $id) {
        $nextStatus = $request->input('status', 'Berhasil');

        return redirect()
            ->route('preview.keuangan.pembayaran.show', $id)
            ->with('status', 'Simulasi pratinjau: status catatan pembayaran #' . $id . ' diperbarui menjadi "' . $nextStatus . '" oleh backend.');
    })->whereNumber('id')->name('keuangan.pembayaran.status');

    Route::get('/keuangan/rekening', fn () => view('keuangan.rekening'))->name('keuangan.rekening');
    Route::get('/keuangan/laporan', fn () => view('keuangan.histori'))->name('keuangan.laporan');
    Route::get('/keuangan/histori', fn () => view('keuangan.histori'))->name('keuangan.histori');

    Route::get('/pensiunan', fn () => view('pensiunan.dashboard'))->name('pensiunan.dashboard');
});
// =========================================================================
// AKHIR STUB FRONTEND
// =========================================================================
