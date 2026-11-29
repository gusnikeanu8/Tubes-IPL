<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// =========================================================================
// STUB FRONTEND: hanya untuk pratinjau halaman login (menggantikan welcome).
// Hapus seluruh blok ini dan ganti dengan controller autentikasi backend.
// =========================================================================
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    return redirect()
        ->route('login')
        ->withInput($request->only('email'))
        ->withErrors([
            'login' => 'Username atau password salah',
        ]);
})->name('login.attempt');
// =========================================================================
// AKHIR STUB FRONTEND
// =========================================================================
