@php
    use App\Services\PensiunanPortalService;

    $statusSlug = str_replace(' ', '-', strtolower($pencairan->status));
    $periodeFmt = PensiunanPortalService::formatPeriode($pencairan->periode_bulan);
    $petugasLabel = $pencairan->keuangan ? "{$pencairan->keuangan->nama} (#{$pencairan->id_keuangan})" : "#{$pencairan->id_keuangan}";
@endphp

@extends('layouts.app')

@section('title', 'Detail Pencairan ' . $periodeFmt . ' - JM RetirePlan')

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
            <h1 class="dash-greeting">Rincian Persetujuan Pencairan</h1>
            <p class="dash-subtitle">Periode {{ $periodeFmt }} ({{ $pencairan->periode_bulan }}) · NIP {{ $pensiunan->nip }}</p>
        </div>

        <div class="dash-header-actions no-print">
            <a href="{{ route('pensiunan.histori') }}" class="btn btn-outline-primary btn-dash-sm px-3 py-2">
                <x-icon name="arrow-left" :size="16" />
                <span>Kembali ke Daftar</span>
            </a>
            <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" onclick="window.print()">
                <x-icon name="printer" :size="18" />
                <span>Cetak Rincian</span>
            </button>
        </div>
    </header>

    <section class="row g-3" aria-label="Detail persetujuan pencairan">
        <div class="col-12 col-lg-7">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="file-text" :size="19" />
                        <span>Informasi Persetujuan &amp; Rekap Pusat</span>
                    </h2>
                    <span class="status-pill status-pill--{{ $statusSlug }}">{{ $pencairan->status }}</span>
                </div>

                <div class="payout-bank-card mb-3">
                    <div class="small opacity-75">Nominal Pencairan Disetujui</div>
                    <div class="h3 fw-bold mb-1" style="color: var(--color-golden-amber);">
                        {{ PensiunanPortalService::formatRupiah($pencairan->jumlah) }}
                    </div>
                    <div class="small opacity-75">
                        Periode: <strong class="text-white">{{ $periodeFmt }}</strong> ·
                        Disetujui: <strong class="text-white">{{ PensiunanPortalService::formatTanggal($pencairan->tanggal_disetujui, true) }}</strong>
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
                    <span class="text-muted">Rekening Tujuan Transfer</span>
                    <span class="fw-semibold">{{ $pensiunan->nama_bank ?? '-' }} · {{ $pensiunan->nomor_rekening ?? '-' }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Nama Pemilik Rekening</span>
                    <span class="fw-semibold">{{ $pensiunan->nama_pemilik_rekening ?? $pensiunan->nama }}</span>
                </div>
                <div class="payout-breakdown-row">
                    <span class="text-muted">Waktu Ekspor ke Kantor Pusat</span>
                    <span class="fw-semibold">{{ $pencairan->tanggal_ekspor ? PensiunanPortalService::formatTanggal($pencairan->tanggal_ekspor, true) : 'Menunggu ekspor rekap' }}</span>
                </div>
                <div class="payout-breakdown-row border-bottom-0">
                    <span class="text-muted">Petugas Keuangan Cabang</span>
                    <span class="fw-semibold">{{ $petugasLabel }}</span>
                </div>

                <p class="small text-muted mt-3 mb-0">
                    Dokumen ini merupakan informasi persetujuan pencairan oleh Divisi Keuangan Kantor Cabang PT Jasa Marga (Persero) Tbk. Eksekusi transfer dana dilakukan oleh bagian keuangan Kantor Pusat melalui sistem perbankan perusahaan berdasarkan file Rekap Pencairan.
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
                    <span class="dash-panel-chip">#{{ $pencairan->id_perhitungan }}</span>
                </div>

                @if ($pencairan->perhitungan)
                    @php
                        $perhitungan = $pencairan->perhitungan;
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
