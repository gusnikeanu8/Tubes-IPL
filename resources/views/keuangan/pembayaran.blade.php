@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $rekapList ??= $data['rekap_pencairan'];

    $totalCount = count($rekapList);
    $disetujuiList = array_filter($rekapList, fn ($t) => $t['status'] === 'Disetujui');
    $dieksporList = array_filter($rekapList, fn ($t) => $t['status'] === 'Diekspor ke Pusat');
    $disetujuiCount = count($disetujuiList);
    $dieksporCount = count($dieksporList);
    $totalNominalFmt = 'Rp ' . number_format(array_sum(array_column($rekapList, 'jumlah')), 0, ',', '.');
    $periodeOptions = array_values(array_unique(array_column($rekapList, 'periode_bulan')));
    rsort($periodeOptions);

    $isAuthKeuangan = auth()->check();
    $exportXlsxHref = $isAuthKeuangan && Route::has('keuangan.rekap.export-xlsx')
        ? route('keuangan.rekap.export-xlsx')
        : route('preview.keuangan.rekap.export-xlsx');
    $buatPembayaranHref = $isAuthKeuangan && Route::has('keuangan.pembayaran.create')
        ? route('keuangan.pembayaran.create')
        : route('preview.keuangan.pembayaran.create');
    $showRouteName = $isAuthKeuangan && Route::has('keuangan.pembayaran.show')
        ? 'keuangan.pembayaran.show'
        : 'preview.keuangan.pembayaran.show';
@endphp

@extends('layouts.app')

@section('title', 'Daftar Rekap Pencairan - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'pembayaran',
        'namaPetugas' => $namaPetugas,
        'pendingBadge' => $disetujuiCount,
    ])
@endsection

@section('content')
    <div data-pembayaran-list>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Persetujuan &amp; Rekap Pencairan</h1>
                <p class="dash-subtitle">Daftar pencairan bulanan yang telah disetujui Divisi Keuangan cabang dan siap diekspor ke Kantor Pusat.</p>
            </div>

            <div class="dash-header-actions no-print">
                <a
                    href="{{ $exportXlsxHref }}"
                    class="btn btn-outline-primary btn-login-outline px-3"
                    style="min-height: 2.75rem;"
                    data-pay-export-xlsx
                    data-base-href="{{ $exportXlsxHref }}"
                >
                    <x-icon name="file-text" :size="18" />
                    <span>Export Excel (.xlsx)</span>
                </a>
                <button type="button" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.75rem;" onclick="window.print()">
                    <x-icon name="printer" :size="18" />
                    <span>Export PDF</span>
                </button>
                <a href="{{ $buatPembayaranHref }}" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.75rem;">
                    <x-icon name="plus-circle" :size="18" />
                    <span>Setujui Pencairan Baru</span>
                </a>
            </div>
        </header>

        {{-- 4 Kartu Ringkas (Status Resmi PRD §8.3: Disetujui & Diekspor ke Pusat) --}}
        <section class="row g-3 mb-4" aria-label="Statistik rekap pencairan">
            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--navy">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--navy">
                            <x-icon name="wallet" :size="19" />
                        </div>
                        <p class="kpi-label">Total Pengajuan</p>
                        <p class="kpi-value mb-1">{{ $totalCount }}</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Masuk rekap pencairan</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--amber">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--amber">
                            <x-icon name="clock" :size="19" />
                        </div>
                        <p class="kpi-label">Disetujui (Siap Ekspor)</p>
                        <p class="kpi-value mb-1">{{ $disetujuiCount }}</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Menunggu dikirim ke pusat</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--success">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--success">
                            <x-icon name="check-circle" :size="19" />
                        </div>
                        <p class="kpi-label">Diekspor ke Pusat</p>
                        <p class="kpi-value mb-1">{{ $dieksporCount }}</p>
                        <p class="kpi-meta kpi-meta--up mb-0">Rekap telah dikirimkan</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--ocean">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--ocean">
                            <x-icon name="bar-chart" :size="19" />
                        </div>
                        <p class="kpi-label">Akumulasi Nominal</p>
                        <p class="kpi-value mb-1" style="font-size: 1.2rem;">{{ $totalNominalFmt }}</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Total seluruh pengajuan</p>
                    </div>
                </article>
            </div>
        </section>

        {{-- Filter Bar Periode Bulan & Status --}}
        <section class="dash-panel mb-4 no-print" aria-label="Filter rekap pencairan">
            <div class="report-filter-bar">
                <div class="report-filter-search">
                    <div class="dash-search-box" style="min-height: 2.75rem;">
                        <x-icon name="search" :size="16" />
                        <input type="search" placeholder="Cari NIP, nama pensiunan, atau bank..." aria-label="Cari rekap pencairan" data-pay-list-search>
                    </div>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter periode bulan" data-pay-list-periode>
                        <option value="all">Semua Periode</option>
                        @foreach ($periodeOptions as $periodeOpt)
                            <option value="{{ $periodeOpt }}">{{ $periodeOpt }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter status pencairan" data-pay-list-status>
                        <option value="all">Semua Status</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="diekspor ke pusat">Diekspor ke Pusat</option>
                    </select>
                </div>

                <button type="button" class="btn btn-outline-primary btn-dash-sm report-filter-reset" data-pay-list-reset>
                    <x-icon name="refresh" :size="16" />
                    <span>Reset</span>
                </button>
            </div>
        </section>

        {{-- Tabel Daftar Rekap Pencairan --}}
        <section class="dash-panel" aria-label="Tabel daftar rekap pencairan">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">
                    <x-icon name="history" :size="19" />
                    <span>Daftar Persetujuan Pencairan Cabang</span>
                </h2>
                <span class="dash-panel-chip" data-pay-list-count>Menampilkan {{ $totalCount }} dari {{ $totalCount }} data</span>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>NIP &amp; Nama Pensiunan</th>
                            <th>Rekening Tujuan</th>
                            <th>Tgl Disetujui</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th class="text-end no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekapList as $index => $row)
                            @php
                                $statusSlug = str_replace(' ', '-', strtolower($row['status']));
                                $needsExport = strtolower($row['status']) === 'disetujui';
                            @endphp
                            <tr
                                data-pay-list-row
                                data-periode="{{ $row['periode_bulan'] }}"
                                data-status="{{ strtolower($row['status']) }}"
                                data-search-text="{{ $row['nip'] . ' ' . $row['nama'] . ' ' . $row['nama_bank'] . ' ' . $row['periode_bulan'] }}"
                            >
                                <td class="fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-bold text-nowrap">{{ $row['periode_bulan'] }}</td>
                                <td>
                                    <div class="fw-bold">{{ $row['nama'] }}</div>
                                    <div class="text-muted small">NIP: {{ $row['nip'] }} · Hitung #{{ $row['id_perhitungan'] }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $row['nama_bank'] }}</div>
                                    <div class="text-muted small">{{ $row['nomor_rekening'] }}</div>
                                </td>
                                <td class="text-nowrap small">{{ $row['tanggal'] }}</td>
                                <td class="fw-bold text-nowrap">{{ $row['jumlah_fmt'] }}</td>
                                <td>
                                    <span class="status-pill status-pill--{{ $statusSlug }}">{{ $row['status'] }}</span>
                                </td>
                                <td class="text-end text-nowrap no-print">
                                    <a
                                        href="{{ route($showRouteName, $row['id']) }}"
                                        class="btn {{ $needsExport ? 'btn-warning' : 'btn-outline-primary' }} btn-dash-sm d-inline-flex align-items-center gap-1"
                                    >
                                        <span>{{ $needsExport ? 'Tinjau' : 'Detail' }}</span>
                                        <x-icon name="chevron-right" :size="14" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="d-none" data-pay-list-empty>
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
