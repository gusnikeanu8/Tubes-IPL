@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $trx ??= $data['transactions'][0];
    $statusAction ??= route('preview.keuangan.pembayaran.status', $trx['id']);
    $pembayaranListHref = auth()->check() && Route::has('keuangan.pembayaran')
        ? route('keuangan.pembayaran')
        : route('preview.keuangan.pembayaran');
    $statusSlug = strtolower($trx['status']);
    $isDone = $statusSlug === 'berhasil';
    $canUpdateStatus = in_array($statusSlug, ['diproses', 'gagal'], true);
@endphp

@extends('layouts.app')

@section('title', 'Detail Pembayaran: ' . $trx['nama'] . ' - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'pembayaran',
        'namaPetugas' => $namaPetugas,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Detail Histori Pembayaran: {{ $trx['nama'] }}</h1>
            <p class="dash-subtitle">Rincian catatan pembayaran dana pensiun PT Jasa Marga (Persero) Tbk.</p>
        </div>

        <div class="dash-header-actions no-print">
            <a href="{{ $pembayaranListHref }}" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;">
                <x-icon name="arrow-left" :size="17" />
                <span>Kembali ke Daftar</span>
            </a>
            <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" onclick="window.print()">
                <x-icon name="printer" :size="17" />
                <span>Cetak Bukti</span>
            </button>
        </div>
    </header>

    @if (session('status'))
        <x-alert type="success" :message="session('status')" />
    @endif

    @if ($errors->has('status'))
        <x-alert type="danger" :message="$errors->first('status')" />
    @endif

    {{-- Status Action Bar --}}
    <section class="slip-status-banner mb-4" aria-label="Status catatan pembayaran">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="fw-bold text-navy">Status Pembayaran:</span>
                <span class="status-pill status-pill--{{ $statusSlug }}">{{ $trx['status'] }}</span>
            </div>
            <div class="small text-muted">
                @if ($isDone)
                    Dicatat pada {{ $trx['tanggal'] }} oleh petugas keuangan {{ $trx['petugas'] }}.
                @else
                    Catatan pembayaran tertanggal {{ $trx['tanggal'] }} oleh {{ $trx['petugas'] }}.
                @endif
            </div>
        </div>

        @if ($canUpdateStatus)
            <div class="d-flex flex-wrap gap-2 no-print">
                <form method="POST" action="{{ $statusAction }}" class="m-0">
                    @csrf
                    <input type="hidden" name="status" value="Berhasil">
                    <button type="submit" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.55rem;">
                        <x-icon name="check-circle" :size="17" />
                        <span>Tandai Berhasil</span>
                    </button>
                </form>

                @if ($statusSlug !== 'gagal')
                    <form method="POST" action="{{ $statusAction }}" class="m-0">
                        @csrf
                        <input type="hidden" name="status" value="Gagal">
                        <button type="submit" class="btn btn-outline-danger px-3" style="min-height: 2.55rem; border-radius: 0.75rem; font-weight: 700;">
                            <x-icon name="x" :size="16" />
                            <span>Tandai Gagal</span>
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </section>

    {{-- 2 Kolom Rincian Pembayaran & Data Pensiunan --}}
    <section class="row g-4 align-items-start" aria-label="Rincian catatan pembayaran">
        <div class="col-12 col-lg-7">
            <article class="slip-paper">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 pb-3 mb-3 border-bottom">
                    <div>
                        <div class="fw-bold text-navy">BUKTI CATATAN PEMBAYARAN PENSIUN</div>
                        <div class="small text-muted">PT Jasa Marga (Persero) Tbk · Divisi Keuangan</div>
                    </div>
                    <span class="dash-panel-chip">REF: {{ $trx['no_referensi'] }}</span>
                </div>

                <div class="payout-breakdown-row">
                    <span class="text-muted">ID Perhitungan Terkait</span>
                    <span class="fw-bold text-navy">#{{ $trx['id_perhitungan'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Uang Pesangon (UP)</span>
                    <span class="fw-semibold">{{ $trx['up_fmt'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Uang Penghargaan Masa Kerja (UPMK)</span>
                    <span class="fw-semibold">{{ $trx['upmk_fmt'] }}</span>
                </div>
                <div class="payout-breakdown-row align-items-center py-3">
                    <span class="text-muted fw-semibold">Jumlah Pembayaran</span>
                    <span class="slip-amount-highlight">{{ $trx['jumlah_fmt'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Tanggal Pembayaran</span>
                    <span class="fw-semibold">{{ $trx['tanggal'] }}</span>
                </div>
                <div class="payout-breakdown-row border-bottom-0">
                    <span class="text-muted">Petugas Keuangan</span>
                    <span class="fw-semibold">{{ $trx['petugas'] }}</span>
                </div>
            </article>
        </div>

        <div class="col-12 col-lg-5 d-flex flex-column gap-3">
            <div class="dash-panel">
                <div class="dash-panel-header mb-3">
                    <h2 class="dash-panel-title">
                        <x-icon name="user" :size="18" />
                        <span>Identitas Pensiunan</span>
                    </h2>
                    <span class="status-pill status-pill--{{ strtolower($trx['status_pensiunan']) }}">{{ $trx['status_pensiunan'] }}</span>
                </div>

                <div class="payout-breakdown-row">
                    <span class="text-muted">Nama Lengkap</span>
                    <span class="fw-bold text-navy">{{ $trx['nama'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">NIP</span>
                    <span class="fw-semibold text-primary">{{ $trx['nip'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Golongan / Masa Kerja</span>
                    <span class="fw-semibold">{{ $trx['golongan'] }} · {{ $trx['masa_kerja_bulat'] }} Tahun</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Tanggal Masuk / Pensiun</span>
                    <span class="fw-semibold small">{{ $trx['tanggal_masuk'] }} – {{ $trx['tanggal_pensiunan'] }}</span>
                </div>
                <div class="payout-breakdown-row border-bottom-0">
                    <span class="text-muted">Jabatan Terakhir</span>
                    <span class="fw-semibold">{{ $trx['jabatan'] }}</span>
                </div>
            </div>

            <div class="dash-panel">
                <div class="dash-panel-header mb-3">
                    <h2 class="dash-panel-title">
                        <x-icon name="bank" :size="18" />
                        <span>Informasi Rekening Pensiunan</span>
                    </h2>
                </div>

                <div class="payout-breakdown-row">
                    <span class="text-muted">Nama Bank</span>
                    <span class="fw-bold text-navy">{{ $trx['nama_bank'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Nomor Rekening</span>
                    <span class="fw-bold" style="font-family: ui-monospace, monospace;">{{ $trx['nomor_rekening'] }}</span>
                </div>
                <div class="payout-breakdown-row border-bottom-0">
                    <span class="text-muted">Nama Pemilik Rekening</span>
                    <span class="fw-semibold">{{ $trx['nama_pemilik_rekening'] }}</span>
                </div>
            </div>
        </div>
    </section>
@endsection
