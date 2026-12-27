@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $daftarRekap ??= $data['rekap_pencairan'];

    $totalCount = count($daftarRekap);
    $dieksporList = array_filter($daftarRekap, fn ($r) => $r['status'] === 'Diekspor ke Pusat');
    $disetujuiList = array_filter($daftarRekap, fn ($r) => $r['status'] === 'Disetujui');
    $dieksporCount = count($dieksporList);
    $disetujuiCount = count($disetujuiList);
    $totalRekapFmt = 'Rp ' . number_format(array_sum(array_column($daftarRekap, 'jumlah')), 0, ',', '.');
    $periodeOptions = array_values(array_unique(array_column($daftarRekap, 'periode_bulan')));
    rsort($periodeOptions);
@endphp

@extends('layouts.app')

@section('title', 'Export Rekap Pencairan ke Kantor Pusat - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'laporan',
        'namaPetugas' => $namaPetugas,
        'pendingBadge' => $disetujuiCount,
    ])
@endsection

@section('content')
    <div data-histori-page>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Export Rekap Pencairan ke Kantor Pusat</h1>
                <p class="dash-subtitle">Siapkan dan ekspor dokumen rekap pencairan bulanan (Excel `.xlsx` &amp; PDF) untuk dikirimkan ke bagian keuangan Kantor Pusat.</p>
            </div>

            <div class="dash-header-actions no-print">
                <a
                    href="{{ route('preview.keuangan.rekap.export-xlsx') }}"
                    class="btn btn-warning btn-login-primary px-3"
                    style="min-height: 2.65rem;"
                    data-report-export-xlsx
                    data-base-href="{{ route('preview.keuangan.rekap.export-xlsx') }}"
                >
                    <x-icon name="file-text" :size="18" />
                    <span>Export Rekap Excel (.xlsx)</span>
                </a>
                <button type="button" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;" data-print-report>
                    <x-icon name="printer" :size="18" />
                    <span>Export / Cetak PDF</span>
                </button>
            </div>
        </header>

        @if (session('status') || session('success'))
            <x-alert type="success" :message="session('status') ?? session('success')" />
        @endif

        @if (session('error') || $errors->any())
            <x-alert type="danger" :message="session('error') ?: $errors->first()" />
        @endif

        {{-- Baris 1: Total Rekap Disetujui + Distribusi Status Pengajuan --}}
        <section class="row g-3 mb-4" aria-label="Ringkasan rekap pencairan ke pusat">
            <div class="col-12 col-lg-5">
                <article class="hero-disbursed-card">
                    <div>
                        <div class="small fw-bold text-uppercase opacity-75 mb-2" style="letter-spacing: 0.06em;">Total Nominal Siap &amp; Diajukan ke Pusat</div>
                        <div class="hero-disbursed-amount mb-2">{{ $totalRekapFmt }}</div>
                        <p class="small opacity-75 mb-0">Akumulasi UP + UPMK yang telah disetujui Divisi Keuangan cabang untuk pencairan oleh Kantor Pusat.</p>
                    </div>
                    <div class="hero-disbursed-footer">
                        <span class="opacity-75">Total Pensiunan Masuk Rekap:</span>
                        <span class="fw-bold">{{ $totalCount }} Pensiunan</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-lg-7">
                <div class="dash-panel d-flex flex-column justify-content-between">
                    <div class="dash-panel-header mb-3">
                        <h2 class="dash-panel-title">
                            <x-icon name="bar-chart" :size="19" />
                            <span>Ringkasan Status Rekap Pencairan</span>
                        </h2>
                        <span class="dash-panel-chip">Cabang → Kantor Pusat</span>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-4">
                            <div class="queue-status-box">
                                <div class="small fw-bold text-navy mb-1">Total Disetujui</div>
                                <div class="queue-status-count text-navy">{{ $totalCount }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Masuk rekap bulanan</div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-4">
                            <div class="queue-status-box">
                                <div class="small fw-bold text-navy mb-1">Siap Diekspor</div>
                                <div class="queue-status-count" style="color: var(--color-golden-amber);">{{ $disetujuiCount }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Status: Disetujui</div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-4">
                            <div class="queue-status-box">
                                <div class="small fw-bold text-navy mb-1">Sudah Diekspor</div>
                                <div class="queue-status-count" style="color: var(--color-success);">{{ $dieksporCount }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Status: Diekspor ke Pusat</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Baris 2: Filter & Arsip Rekap Pencairan Pensiunan --}}
        <section class="dash-panel" aria-label="Arsip rekap pencairan pensiunan">
            <div class="dash-panel-header flex-wrap">
                <div>
                    <h2 class="dash-panel-title">
                        <x-icon name="history" :size="19" />
                        <span>Daftar Rekap Pencairan untuk Kantor Pusat</span>
                    </h2>
                    <p class="small text-muted mb-0 mt-1" data-report-count>
                        Menampilkan {{ $totalCount }} dari {{ $totalCount }} data
                    </p>
                </div>
            </div>

            <div class="mb-3 report-filter-bar no-print">
                <div class="report-filter-search">
                    <div class="dash-search-box" style="min-height: 2.75rem;">
                        <x-icon name="search" :size="16" />
                        <input type="search" placeholder="Cari nama, NIP, atau rekening..." aria-label="Cari rekap pencairan" data-report-search>
                    </div>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter periode bulan" data-report-periode>
                        <option value="all">Semua Periode</option>
                        @foreach ($periodeOptions as $periodeOpt)
                            <option value="{{ $periodeOpt }}">{{ $periodeOpt }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter status rekap" data-report-status>
                        <option value="all">Semua Status</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="diekspor ke pusat">Diekspor ke Pusat</option>
                    </select>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter bank terdaftar" data-report-bank>
                        <option value="all">Semua Bank</option>
                        <option value="Bank Mandiri">Bank Mandiri</option>
                        <option value="BRI">BRI</option>
                        <option value="BNI">BNI</option>
                        <option value="BCA">BCA</option>
                    </select>
                </div>

                <button type="button" class="btn btn-outline-primary btn-dash-sm report-filter-reset" title="Reset filter" aria-label="Reset filter rekap" data-report-reset>
                    <x-icon name="refresh" :size="16" />
                    <span>Reset</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>NIP &amp; Nama Pensiunan</th>
                            <th>Rekening Tujuan</th>
                            <th>Total Pencairan</th>
                            <th>Tgl Disetujui</th>
                            <th>Status</th>
                            <th>Petugas Cabang</th>
                            <th class="text-end no-print">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarRekap as $row)
                            @php
                                $statusSlug = str_replace(' ', '-', strtolower($row['status']));
                            @endphp
                            <tr
                                data-report-row
                                data-periode="{{ $row['periode_bulan'] }}"
                                data-date="{{ $row['tanggal_iso'] }}"
                                data-nip="{{ $row['nip'] }}"
                                data-nama="{{ $row['nama'] }}"
                                data-bank="{{ $row['nama_bank'] }}"
                                data-rek="{{ $row['nomor_rekening'] }}"
                                data-petugas="{{ $row['petugas'] }}"
                                data-status="{{ strtolower($row['status']) }}"
                                data-status-label="{{ $row['status'] }}"
                                data-jumlah-fmt="{{ $row['jumlah_fmt'] }}"
                                data-search-text="{{ $row['periode_bulan'] . ' ' . $row['nip'] . ' ' . $row['nama'] . ' ' . $row['nama_bank'] . ' ' . $row['nomor_rekening'] }}"
                            >
                                <td class="fw-bold text-nowrap">{{ $row['periode_bulan'] }}</td>
                                <td>
                                    <div class="fw-bold">{{ $row['nama'] }}</div>
                                    <div class="text-muted small">NIP: {{ $row['nip'] }} · Hitung #{{ $row['id_perhitungan'] }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $row['nama_bank'] }}</div>
                                    <div class="text-muted small">{{ $row['nomor_rekening'] }}</div>
                                </td>
                                <td class="fw-bold text-nowrap">{{ $row['jumlah_fmt'] }}</td>
                                <td class="text-nowrap small">{{ $row['tanggal'] }}</td>
                                <td>
                                    <span class="status-pill status-pill--{{ $statusSlug }}">{{ $row['status'] }}</span>
                                </td>
                                <td class="small text-muted text-nowrap">{{ $row['petugas'] }}</td>
                                <td class="text-end no-print">
                                    <a href="{{ route('preview.keuangan.pembayaran.show', $row['id']) }}" class="btn btn-outline-primary btn-dash-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="d-none" data-report-empty>
                            <td colspan="8" class="text-center text-muted py-4">
                                Tidak ada data rekap pencairan yang sesuai dengan filter Anda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
