@php
    use App\Services\PensiunanPortalService;

    $namaPensiunan = $pensiunan?->nama ?? auth()->user()->nama;
@endphp

@extends('layouts.app')

@section('title', 'Rincian Perhitungan UP & UPMK - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'perhitungan',
        'namaPensiunan' => $namaPensiunan,
        'jumlahHistori' => $jumlahHistori ?? 0,
        'jumlahBerkasMenunggu' => $jumlahBerkasMenunggu ?? 0,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Rincian Perhitungan UP &amp; UPMK</h1>
            <p class="dash-subtitle">
                @if ($pensiunan)
                    Transparansi dasar masa kerja, komponen upah, dan aturan perhitungan untuk NIP {{ $pensiunan->nip }}
                @else
                    Informasi perhitungan hak dana pensiun Anda
                @endif
            </p>
        </div>

        <div class="dash-header-actions no-print">
            <a href="{{ route('dashboard.pensiunan') }}" class="btn btn-outline-primary btn-dash-sm px-3 py-2">
                <x-icon name="arrow-left" :size="16" />
                <span>Kembali ke Ringkasan</span>
            </a>
            <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" onclick="window.print()">
                <x-icon name="printer" :size="18" />
                <span>Cetak Rincian</span>
            </button>
        </div>
    </header>

    @if (! $pensiunan)
        <div class="alert alert-warning" role="alert">
            Akun Anda belum terhubung dengan data pensiunan. Silakan hubungi bagian HRD untuk verifikasi data.
        </div>
    @else
        {{-- Ringkasan Dasar Masa Kerja & Komponen Gaji --}}
        <section class="row g-3 mb-4" aria-label="Dasar perhitungan masa kerja dan upah">
            <div class="col-12 col-lg-6">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="calendar" :size="19" />
                            <span>Dasar Perhitungan Masa Kerja</span>
                        </h2>
                        <span class="dash-panel-chip">Aturan Pembulatan</span>
                    </div>

                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Mulai Kerja</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_masuk, true) }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Pensiun</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_pensiunan, true) }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Masa Kerja Aktual</span>
                        <span class="fw-semibold">
                            @if ($estimasiMasaKerja)
                                {{ $estimasiMasaKerja['tahun_aktual'] }} tahun {{ $estimasiMasaKerja['sisa_bulan'] }} bulan ({{ $estimasiMasaKerja['total_bulan'] }} bulan)
                            @elseif ($perhitunganTerbaru)
                                {{ $perhitunganTerbaru->masa_kerja }} bulan
                            @else
                                Belum tersedia
                            @endif
                        </span>
                    </div>
                    <div class="payout-breakdown-row border-bottom-0">
                        <span class="text-muted">Masa Kerja Pembulatan</span>
                        <span class="fw-bold text-navy">
                            @if ($perhitunganTerbaru)
                                {{ $perhitunganTerbaru->masa_kerja_bulat }} tahun ({{ $perhitunganTerbaru->masa_kerja_bulat * 12 }} bulan)
                            @elseif ($estimasiMasaKerja)
                                {{ $estimasiMasaKerja['tahun_bulat'] }} tahun ({{ $estimasiMasaKerja['bulan_aturan'] }} bulan)
                            @else
                                -
                            @endif
                        </span>
                    </div>

                    <p class="small text-muted mt-3 mb-0">
                        Ketentuan pembulatan: sisa masa kerja 0–5 bulan dibulatkan ke bawah, sedangkan sisa 6–11 bulan dibulatkan ke atas.
                    </p>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="wallet" :size="19" />
                            <span>Komponen Gaji Pensiun</span>
                        </h2>
                        <span class="dash-panel-chip">{{ $gaji ? 'Tersedia' : 'Belum Tersedia' }}</span>
                    </div>

                    @if ($gaji)
                        <div class="payout-breakdown-row">
                            <span class="text-muted">Jabatan Terakhir</span>
                            <span class="fw-semibold">{{ $gaji->jabatan ?? '-' }}</span>
                        </div>
                        <div class="payout-breakdown-row">
                            <span class="text-muted">Gaji Pokok</span>
                            <span class="fw-semibold">{{ PensiunanPortalService::formatRupiah($gaji->pokok) }}</span>
                        </div>
                        <div class="payout-breakdown-row">
                            <span class="text-muted">Tunjangan</span>
                            <span class="fw-semibold">{{ PensiunanPortalService::formatRupiah($gaji->tunjangan) }}</span>
                        </div>
                        <div class="dash-highlight-bar mt-3">
                            <span>Total Upah Dasar Perhitungan</span>
                            <span class="fs-6 fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($gaji->total) }}</span>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            Data gaji pensiun untuk NIP {{ $pensiunan->nip }} belum tersedia pada sistem.
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Hasil Perhitungan Terbaru & Parameter Aturan --}}
        <section class="dash-panel mb-4" aria-label="Detail rumus dan parameter perhitungan">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">
                    <x-icon name="calculator" :size="19" />
                    <span>Rumus &amp; Hasil Perhitungan Terbaru</span>
                </h2>
                @if ($perhitunganTerbaru)
                    <span class="dash-panel-chip">ID Perhitungan #{{ $perhitunganTerbaru->id_perhitungan }}</span>
                @endif
            </div>

            @if ($perhitunganTerbaru)
                <div class="row g-3">
                    <div class="col-12 col-lg-7">
                        <div class="d-flex flex-column gap-2">
                            <div class="report-audit-box">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-navy">1. Uang Pesangon (UP)</span>
                                    <span class="fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->up) }}</span>
                                </div>
                                <div class="small text-muted">
                                    Rumus: <code>bulan_up × total_upah × faktor_up</code><br>
                                    Perhitungan: {{ $perhitunganTerbaru->bulan_up }} × {{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->total_upah) }} × {{ number_format((float) $perhitunganTerbaru->faktor_up, 2, '.', '') }}
                                </div>
                            </div>

                            <div class="report-audit-box">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-navy">2. Uang Penghargaan Masa Kerja (UPMK)</span>
                                    <span class="fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->upmk) }}</span>
                                </div>
                                <div class="small text-muted">
                                    Rumus: <code>bulan_upmk × total_upah × faktor_upmk</code><br>
                                    Perhitungan: {{ $perhitunganTerbaru->bulan_upmk }} × {{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->total_upah) }} × {{ number_format((float) $perhitunganTerbaru->faktor_upmk, 2, '.', '') }}
                                </div>
                            </div>

                            <div class="dash-highlight-bar mt-1">
                                <span>Total Dana Pensiun (UP + UPMK)</span>
                                <span class="fs-5 fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->total) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-5">
                        <div class="report-audit-box h-100">
                            <div class="fw-bold text-navy mb-2">Parameter Aturan yang Diterapkan</div>
                            <div class="payout-breakdown-row">
                                <span class="text-muted">ID Aturan</span>
                                <span class="fw-semibold">#{{ $perhitunganTerbaru->id_aturan }}</span>
                            </div>
                            <div class="payout-breakdown-row">
                                <span class="text-muted">Rentang Masa Kerja</span>
                                <span class="fw-semibold">
                                    @if ($perhitunganTerbaru->aturan)
                                        {{ $perhitunganTerbaru->aturan->min_bulan }} – {{ $perhitunganTerbaru->aturan->max_bulan ?? 'Tidak terbatas' }} bulan
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            <div class="payout-breakdown-row">
                                <span class="text-muted">Masa Berlaku Aturan</span>
                                <span class="fw-semibold">
                                    @if ($perhitunganTerbaru->aturan)
                                        {{ PensiunanPortalService::formatTanggal($perhitunganTerbaru->aturan->mulai) }} – {{ $perhitunganTerbaru->aturan->sampai ? PensiunanPortalService::formatTanggal($perhitunganTerbaru->aturan->sampai) : 'Seterusnya' }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            <div class="payout-breakdown-row">
                                <span class="text-muted">Tanggal Perhitungan</span>
                                <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($perhitunganTerbaru->tanggal) }}</span>
                            </div>
                            <div class="payout-breakdown-row border-bottom-0">
                                <span class="text-muted">Petugas Keuangan</span>
                                <span class="fw-semibold">{{ $perhitunganTerbaru->keuangan?->nama ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center text-muted py-4">
                    Belum ada hasil perhitungan dana pensiun yang tersimpan untuk akun Anda.
                </div>
            @endif
        </section>

        {{-- Riwayat Seluruh Perhitungan --}}
        @if ($riwayatPerhitungan->isNotEmpty())
            <section class="dash-panel" aria-label="Riwayat perhitungan dana pensiun">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="file-text" :size="19" />
                        <span>Riwayat Catatan Perhitungan</span>
                    </h2>
                    <span class="dash-panel-chip">{{ $riwayatPerhitungan->count() }} Catatan</span>
                </div>

                <div class="table-responsive">
                    <table class="table dash-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal Hitung</th>
                                <th>Masa Kerja</th>
                                <th class="text-end">Total Upah</th>
                                <th class="text-end">UP</th>
                                <th class="text-end">UPMK</th>
                                <th class="text-end">Total Dana</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayatPerhitungan as $item)
                                <tr>
                                    <td class="fw-bold">#{{ $item->id_perhitungan }}</td>
                                    <td class="text-nowrap">{{ PensiunanPortalService::formatTanggal($item->tanggal) }}</td>
                                    <td>{{ $item->masa_kerja_bulat }} thn ({{ $item->masa_kerja }} bln)</td>
                                    <td class="text-end text-nowrap">{{ PensiunanPortalService::formatRupiah($item->total_upah) }}</td>
                                    <td class="text-end text-nowrap">{{ PensiunanPortalService::formatRupiah($item->up) }}</td>
                                    <td class="text-end text-nowrap">{{ PensiunanPortalService::formatRupiah($item->upmk) }}</td>
                                    <td class="text-end fw-bold text-nowrap">{{ PensiunanPortalService::formatRupiah($item->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    @endif
@endsection
