@php
    use App\Models\RekapPencairan;
    use App\Services\PensiunanPortalService;

    $namaPensiunan = $pensiunan?->nama ?? auth()->user()->nama;
@endphp

@extends('layouts.app')

@section('title', 'Status Pencairan - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'histori',
        'namaPensiunan' => $namaPensiunan,
        'jumlahHistori' => $totalSemuaPencairan ?? 0,
        'jumlahBerkasMenunggu' => $jumlahBerkasMenunggu ?? 0,
    ])
@endsection

@section('content')
    <div data-histori-page>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Status Pengajuan &amp; Rekap Pencairan</h1>
                <p class="dash-subtitle">
                    @if ($pensiunan)
                        Progres persetujuan cabang dan pengiriman rekap ke Kantor Pusat untuk NIP {{ $pensiunan->nip }}
                    @else
                        Status pengajuan pencairan milik akun Anda
                    @endif
                </p>
            </div>

            <div class="dash-header-actions no-print">
                <a href="{{ route('dashboard.pensiunan') }}" class="btn btn-outline-primary btn-dash-sm px-3 py-2">
                    <x-icon name="arrow-left" :size="16" />
                    <span>Ringkasan</span>
                </a>
                <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" data-print-report>
                    <x-icon name="printer" :size="18" />
                    <span>Cetak Status</span>
                </button>
            </div>
        </header>

        @if (! $pensiunan)
            <div class="alert alert-warning" role="alert">
                Akun Anda belum terhubung dengan data pensiunan. Silakan hubungi bagian HRD untuk verifikasi data.
            </div>
        @else
            {{-- Ringkasan Nominal per Status Pencairan --}}
            <section class="row g-3 mb-4" aria-label="Ringkasan status pencairan">
                <div class="col-12 col-md-4">
                    <article class="kpi-card kpi-card--ocean">
                        <div>
                            <div class="kpi-icon-badge kpi-icon-badge--ocean">
                                <x-icon name="wallet" :size="20" />
                            </div>
                            <p class="kpi-label">Total Diajukan</p>
                            <p class="kpi-value mb-1">{{ PensiunanPortalService::formatRupiah($ringkasanPencairan['total_diajukan']) }}</p>
                            <p class="kpi-meta kpi-meta--warn mb-0">{{ $ringkasanPencairan['count_total'] }} pengajuan tercatat</p>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-4">
                    <article class="kpi-card kpi-card--amber">
                        <div>
                            <div class="kpi-icon-badge kpi-icon-badge--amber">
                                <x-icon name="clock" :size="20" />
                            </div>
                            <p class="kpi-label">Disetujui Cabang</p>
                            <p class="kpi-value mb-1">{{ PensiunanPortalService::formatRupiah($ringkasanPencairan['total_disetujui']) }}</p>
                            <p class="kpi-meta kpi-meta--warn mb-0">{{ $ringkasanPencairan['count_disetujui'] }} menunggu ekspor ke pusat</p>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-4">
                    <article class="kpi-card kpi-card--success">
                        <div>
                            <div class="kpi-icon-badge kpi-icon-badge--success">
                                <x-icon name="check-circle" :size="20" />
                            </div>
                            <p class="kpi-label">Diekspor ke Pusat</p>
                            <p class="kpi-value mb-1">{{ PensiunanPortalService::formatRupiah($ringkasanPencairan['total_diekspor']) }}</p>
                            <p class="kpi-meta kpi-meta--up mb-0">{{ $ringkasanPencairan['count_diekspor'] }} rekap dikirim ke Kantor Pusat</p>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Filter & Tabel Status Pencairan --}}
            <section class="dash-panel" aria-label="Daftar status rekap pencairan">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="history" :size="19" />
                        <span>Daftar Pengajuan &amp; Rekap Pencairan</span>
                    </h2>
                    <span class="dash-panel-chip" data-report-count>
                        Menampilkan {{ $rekapPencairan->count() }} dari {{ $totalSemuaPencairan }} data
                    </span>
                </div>

                @if ($totalSemuaPencairan > 0)
                    <form method="GET" action="{{ route('pensiunan.histori') }}" class="row g-2 align-items-end mb-3 no-print">
                        <div class="col-12 col-md-4">
                            <label for="filter-q" class="form-label small fw-semibold text-muted mb-1">Cari Periode / Petugas</label>
                            <input
                                id="filter-q"
                                type="text"
                                name="q"
                                value="{{ $filters['q'] }}"
                                class="form-control dash-search-input"
                                placeholder="Cari periode (2026-12) atau petugas..."
                                data-report-search
                            >
                        </div>

                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="filter-status" class="form-label small fw-semibold text-muted mb-1">Status</label>
                            <select id="filter-status" name="status" class="form-select dash-search-input" data-report-status>
                                <option value="all" @selected($filters['status'] === 'all')>Semua Status</option>
                                @foreach (RekapPencairan::STATUSES as $statusOption)
                                    <option value="{{ strtolower($statusOption) }}" @selected(strcasecmp($filters['status'], $statusOption) === 0)>
                                        {{ $statusOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-2">
                            <label for="filter-from" class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                            <input id="filter-from" type="date" name="from" value="{{ $filters['from'] }}" class="form-control dash-search-input" data-report-from>
                        </div>

                        <div class="col-6 col-md-2">
                            <label for="filter-to" class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                            <input id="filter-to" type="date" name="to" value="{{ $filters['to'] }}" class="form-control dash-search-input" data-report-to>
                        </div>

                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-dash-sm flex-grow-1" style="min-height: 2.5rem;">
                                Filter
                            </button>
                            <a href="{{ route('pensiunan.histori') }}" class="btn btn-outline-primary btn-dash-sm" style="min-height: 2.5rem;" data-report-reset>
                                Reset
                            </a>
                        </div>
                    </form>
                @endif

                @if ($rekapPencairan->isEmpty())
                    <div class="text-center text-muted py-5">
                        @if ($totalSemuaPencairan === 0)
                            Belum ada data persetujuan pencairan yang tersedia untuk akun Anda.
                        @else
                            Tidak ada data rekap pencairan yang sesuai dengan filter pencarian Anda.
                        @endif
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table dash-table">
                            <thead>
                                <tr>
                                    <th>Periode Bulan</th>
                                    <th>Tgl Disetujui</th>
                                    <th>ID Perhitungan</th>
                                    <th>Rekening Terdaftar</th>
                                    <th>Petugas Keuangan</th>
                                    <th>Status</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rekapPencairan as $row)
                                    @php
                                        $statusSlug = str_replace(' ', '-', strtolower($row->status));
                                        $tanggalFmt = PensiunanPortalService::formatTanggal($row->tanggal_disetujui);
                                        $eksporFmt = $row->tanggal_ekspor ? PensiunanPortalService::formatTanggal($row->tanggal_ekspor) : 'Menunggu ekspor ke pusat';
                                        $periodeFmt = PensiunanPortalService::formatPeriode($row->periode_bulan);
                                        $jumlahFmt = PensiunanPortalService::formatRupiah($row->jumlah);
                                        $petugasLabel = $row->keuangan ? "{$row->keuangan->nama} (#{$row->id_keuangan})" : "#{$row->id_keuangan}";
                                        $searchText = implode(' ', [$row->periode_bulan, $periodeFmt, $row->status, $petugasLabel]);
                                    @endphp
                                    <tr
                                        data-report-row
                                        data-search-text="{{ $searchText }}"
                                        data-periode="{{ $periodeFmt }}"
                                        data-date="{{ $row->tanggal_disetujui?->format('Y-m-d') }}"
                                        data-date-label="{{ $tanggalFmt }}"
                                        data-ekspor-label="{{ $eksporFmt }}"
                                        data-nip="{{ $pensiunan->nip }}"
                                        data-nama="{{ $pensiunan->nama }}"
                                        data-bank="{{ $pensiunan->nama_bank ?? '-' }}"
                                        data-rek="{{ $pensiunan->nomor_rekening ?? '-' }}"
                                        data-petugas="{{ $petugasLabel }}"
                                        data-status="{{ strtolower($row->status) }}"
                                        data-status-label="{{ $row->status }}"
                                        data-jumlah-fmt="{{ $jumlahFmt }}"
                                    >
                                        <td class="fw-bold text-nowrap">{{ $periodeFmt }} ({{ $row->periode_bulan }})</td>
                                        <td class="text-nowrap">{{ $tanggalFmt }}</td>
                                        <td class="fw-semibold text-nowrap">#{{ $row->id_perhitungan }}</td>
                                        <td class="text-nowrap">{{ $pensiunan->nama_bank ?? '-' }} · {{ $pensiunan->nomor_rekening ?? '-' }}</td>
                                        <td class="text-nowrap">{{ $petugasLabel }}</td>
                                        <td>
                                            <span class="status-pill status-pill--{{ $statusSlug }}">{{ $row->status }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-nowrap">{{ $jumlahFmt }}</td>
                                        <td class="text-end no-print text-nowrap">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-dash-sm" data-receipt-open>
                                                    Ringkasan
                                                </button>
                                                <a href="{{ route('pensiunan.histori.show', $row->id_pencairan) }}" class="btn btn-outline-primary btn-dash-sm">
                                                    Detail
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="d-none" data-report-empty>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Tidak ada data rekap pencairan yang sesuai dengan filter pencarian Anda.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif
    </div>

    @include('pensiunan.partials.receipt-modal', ['pensiunan' => $pensiunan])
@endsection
