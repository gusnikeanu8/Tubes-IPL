@php
    use App\Services\PensiunanPortalService;

    $statusSlug = strtolower($pembayaran->status);
    $petugasLabel = $pembayaran->keuangan ? "{$pembayaran->keuangan->nama} (#{$pembayaran->id_keuangan})" : "#{$pembayaran->id_keuangan}";
@endphp

@extends('layouts.app')

@section('title', 'Detail Pembayaran ' . $pembayaran->no_referensi . ' - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'histori',
        'namaPensiunan' => $pensiunan->nama,
        'jumlahHistori' => $jumlahHistori ?? 0,
        'jumlahBerkasMenunggu' => $jumlahBerkasMenunggu ?? 0,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Slip Catatan Pembayaran</h1>
            <p class="dash-subtitle">Nomor Referensi {{ $pembayaran->no_referensi }} · NIP {{ $pensiunan->nip }}</p>
        </div>

        <div class="dash-header-actions no-print">
            <a href="{{ route('pensiunan.histori') }}" class="btn btn-outline-primary btn-dash-sm px-3 py-2">
                <x-icon name="arrow-left" :size="16" />
                <span>Kembali ke Histori</span>
            </a>
            <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" onclick="window.print()">
                <x-icon name="printer" :size="18" />
                <span>Cetak Slip</span>
            </button>
        </div>
    </header>

    <section class="row g-3" aria-label="Detail slip pembayaran">
        <div class="col-12 col-lg-7">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="file-text" :size="19" />
                        <span>Informasi Pencatatan Pembayaran</span>
                    </h2>
                    <span class="status-pill status-pill--{{ $statusSlug }}">{{ $pembayaran->status }}</span>
                </div>

                <div class="payout-bank-card mb-3">
                    <div class="small opacity-75">Jumlah Pembayaran Tercatat</div>
                    <div class="h3 fw-bold mb-1" style="color: var(--color-golden-amber);">
                        {{ PensiunanPortalService::formatRupiah($pembayaran->jumlah) }}
                    </div>
                    <div class="small opacity-75">
                        No. Referensi: <strong class="text-white">{{ $pembayaran->no_referensi }}</strong> ·
                        Tanggal: <strong class="text-white">{{ PensiunanPortalService::formatTanggal($pembayaran->tanggal, true) }}</strong>
                    </div>
                </div>

                <div class="payout-breakdown-row">
                    <span class="text-muted">Nama Pensiunan</span>
                    <span class="fw-bold text-navy">{{ $pensiunan->nama }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">NIP</span>
                    <span class="fw-semibold">{{ $pensiunan->nip }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Rekening Terdaftar</span>
                    <span class="fw-semibold">{{ $pensiunan->nama_bank ?? '-' }} · {{ $pensiunan->nomor_rekening ?? '-' }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Nama Pemilik Rekening</span>
                    <span class="fw-semibold">{{ $pensiunan->nama_pemilik_rekening ?? $pensiunan->nama }}</span>
                </div>
                <div class="payout-breakdown-row border-bottom-0">
                    <span class="text-muted">Petugas Keuangan Pencatat</span>
                    <span class="fw-semibold">{{ $petugasLabel }}</span>
                </div>

                <p class="small text-muted mt-3 mb-0">
                    Dokumen ini merupakan catatan administrasi pembayaran oleh Divisi Keuangan pada Sistem Informasi Pembayaran Pensiunan PT Jasa Marga (Persero) Tbk. Sistem tidak melakukan transfer dana bank secara otomatis.
                </p>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="calculator" :size="19" />
                        <span>Referensi Perhitungan Terkait</span>
                    </h2>
                    <span class="dash-panel-chip">#{{ $pembayaran->id_perhitungan }}</span>
                </div>

                @if ($pembayaran->perhitungan)
                    @php
                        $perhitungan = $pembayaran->perhitungan;
                    @endphp
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Perhitungan</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($perhitungan->tanggal) }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Masa Kerja Pembulatan</span>
                        <span class="fw-semibold">{{ $perhitungan->masa_kerja_bulat }} tahun ({{ $perhitungan->masa_kerja }} bulan)</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Total Upah Dasar</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatRupiah($perhitungan->total_upah) }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Nominal UP ({{ $perhitungan->bulan_up }} bln × {{ number_format((float) $perhitungan->faktor_up, 2, '.', '') }})</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatRupiah($perhitungan->up) }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Nominal UPMK ({{ $perhitungan->bulan_upmk }} bln × {{ number_format((float) $perhitungan->faktor_upmk, 2, '.', '') }})</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatRupiah($perhitungan->upmk) }}</span>
                    </div>
                    <div class="dash-highlight-bar mt-3">
                        <span>Total Hak Pensiun</span>
                        <span class="fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($perhitungan->total) }}</span>
                    </div>
                @else
                    <div class="text-muted small py-3">
                        Detail perhitungan terkait tidak tersedia.
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
