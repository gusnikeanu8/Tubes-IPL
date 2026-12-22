@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $trx ??= $data['rekap_pencairan'][0];
    $statusSlug = str_replace(' ', '-', strtolower($trx['status']));
    $isExported = strtolower($trx['status']) === 'diekspor ke pusat';
    $isAuthKeuangan = auth()->check();
    $pembayaranHref = $isAuthKeuangan && Route::has('keuangan.pembayaran')
        ? route('keuangan.pembayaran')
        : route('preview.keuangan.pembayaran');
    $exportXlsxHref = $isAuthKeuangan && Route::has('keuangan.rekap.export-xlsx')
        ? route('keuangan.rekap.export-xlsx', ['periode' => $trx['periode_bulan']])
        : route('preview.keuangan.rekap.export-xlsx', ['periode' => $trx['periode_bulan']]);
    $statusAction ??= $isAuthKeuangan && Route::has('keuangan.pembayaran.status')
        ? route('keuangan.pembayaran.status', $trx['id'])
        : route('preview.keuangan.pembayaran.status', $trx['id']);
@endphp

@extends('layouts.app')

@section('title', 'Detail Pencairan: ' . $trx['nama'] . ' - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'pembayaran',
        'namaPetugas' => $namaPetugas,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Detail Persetujuan Pencairan: {{ $trx['nama'] }}</h1>
            <p class="dash-subtitle">Rincian daftar pencairan dana pensiun cabang untuk diajukan ke Kantor Pusat PT Jasa Marga (Persero) Tbk.</p>
        </div>

        <div class="dash-header-actions no-print">
            <a href="{{ $pembayaranHref }}" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;">
                <x-icon name="arrow-left" :size="17" />
                <span>Kembali ke Rekap</span>
            </a>
            <a href="{{ $exportXlsxHref }}" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;">
                <x-icon name="file-text" :size="17" />
                <span>Export Excel (.xlsx)</span>
            </a>
            <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" onclick="window.print()">
                <x-icon name="printer" :size="17" />
                <span>Cetak PDF</span>
            </button>
        </div>
    </header>

    @if (session('status'))
        <x-alert type="success" :message="session('status')" />
    @endif

    {{-- Status Action Bar --}}
    <section class="slip-status-banner mb-4" aria-label="Status persetujuan pencairan">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="fw-bold text-navy">Status Pencairan:</span>
                <span class="status-pill status-pill--{{ $statusSlug }}">{{ $trx['status'] }}</span>
            </div>
            <div class="small text-muted">
                @if ($isExported)
                    Disetujui pada {{ $trx['tanggal'] }} · Diekspor ke Kantor Pusat pada {{ $trx['tanggal_ekspor'] }} oleh {{ $trx['petugas'] }}.
                @else
                    Disetujui pada {{ $trx['tanggal'] }} (Periode {{ $trx['periode_bulan'] }}) oleh {{ $trx['petugas'] }} — siap diekspor ke Kantor Pusat.
                @endif
            </div>
        </div>

        @if (! $isExported)
            <div class="d-flex flex-wrap gap-2 no-print">
                <form method="POST" action="{{ $statusAction }}" class="m-0">
                    @csrf
                    <input type="hidden" name="status" value="Diekspor ke Pusat">
                    <button type="submit" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.55rem;">
                        <x-icon name="check-circle" :size="17" />
                        <span>Tandai Sudah Diekspor ke Pusat</span>
                    </button>
                </form>
            </div>
        @endif
    </section>

    {{-- 2 Kolom Rincian Pencairan & Data Pensiunan --}}
    <section class="row g-4 align-items-start" aria-label="Rincian persetujuan pencairan">
        <div class="col-12 col-lg-7">
            <article class="slip-paper">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 pb-3 mb-3 border-bottom">
                    <div>
                        <div class="fw-bold text-navy">LEMBAR PERSETUJUAN PENCAIRAN CABANG</div>
                        <div class="small text-muted">PT Jasa Marga (Persero) Tbk · Divisi Keuangan Cabang</div>
                    </div>
                    <span class="dash-panel-chip">PERIODE: {{ $trx['periode_bulan'] }}</span>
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
                    <span class="text-muted fw-semibold">Total Diajukan untuk Pencairan</span>
                    <span class="slip-amount-highlight">{{ $trx['jumlah_fmt'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Tanggal Disetujui Cabang</span>
                    <span class="fw-semibold">{{ $trx['tanggal'] }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Waktu Ekspor ke Kantor Pusat</span>
                    <span class="fw-semibold">{{ $trx['tanggal_ekspor'] }}</span>
                </div>
                <div class="payout-breakdown-row border-bottom-0">
                    <span class="text-muted">Petugas Keuangan Cabang</span>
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
                        <span>Rekening Tujuan Transfer Kantor Pusat</span>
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
