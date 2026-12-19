@php
    use App\Models\HistoriPembayaran;
    use App\Services\PensiunanPortalService;

    $namaPensiunan = $pensiunan?->nama ?? auth()->user()->nama;
@endphp

@extends('layouts.app')

@section('title', 'Histori Pembayaran - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'histori',
        'namaPensiunan' => $namaPensiunan,
        'jumlahHistori' => $totalSemuaHistori ?? 0,
        'jumlahBerkasMenunggu' => $jumlahBerkasMenunggu ?? 0,
    ])
@endsection

@section('content')
    <div data-histori-page>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Histori Pembayaran Pensiun</h1>
                <p class="dash-subtitle">
                    @if ($pensiunan)
                        Daftar catatan pembayaran oleh Divisi Keuangan untuk NIP {{ $pensiunan->nip }}
                    @else
                        Catatan histori pembayaran milik akun Anda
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
                    <span>Cetak Histori</span>
                </button>
            </div>
        </header>

        @if (! $pensiunan)
            <div class="alert alert-warning" role="alert">
                Akun Anda belum terhubung dengan data pensiunan. Silakan hubungi bagian HRD untuk verifikasi data.
            </div>
        @else
            {{-- Ringkasan Nominal per Status --}}
            <section class="row g-3 mb-4" aria-label="Ringkasan status pembayaran">
                <div class="col-12 col-md-4">
                    <article class="kpi-card kpi-card--success">
                        <div>
                            <div class="kpi-icon-badge kpi-icon-badge--success">
                                <x-icon name="check-circle" :size="20" />
                            </div>
                            <p class="kpi-label">Total Pembayaran Berhasil</p>
                            <p class="kpi-value mb-1">{{ PensiunanPortalService::formatRupiah($ringkasanPembayaran['total_berhasil']) }}</p>
                            <p class="kpi-meta kpi-meta--up mb-0">{{ $ringkasanPembayaran['count_berhasil'] }} transaksi berhasil</p>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-4">
                    <article class="kpi-card kpi-card--amber">
                        <div>
                            <div class="kpi-icon-badge kpi-icon-badge--amber">
                                <x-icon name="clock" :size="20" />
                            </div>
                            <p class="kpi-label">Sedang Diproses</p>
                            <p class="kpi-value mb-1">{{ PensiunanPortalService::formatRupiah($ringkasanPembayaran['total_diproses']) }}</p>
                            <p class="kpi-meta kpi-meta--warn mb-0">{{ $ringkasanPembayaran['count_diproses'] }} transaksi diproses</p>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-4">
                    <article class="kpi-card kpi-card--ocean">
                        <div>
                            <div class="kpi-icon-badge kpi-icon-badge--ocean">
                                <x-icon name="alert-circle" :size="20" />
                            </div>
                            <p class="kpi-label">Pembayaran Gagal</p>
                            <p class="kpi-value mb-1">{{ PensiunanPortalService::formatRupiah($ringkasanPembayaran['total_gagal']) }}</p>
                            <p class="kpi-meta kpi-meta--warn mb-0">{{ $ringkasanPembayaran['count_gagal'] }} transaksi gagal</p>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Filter & Tabel Histori --}}
            <section class="dash-panel" aria-label="Daftar histori pembayaran">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="history" :size="19" />
                        <span>Catatan Transaksi Pembayaran</span>
                    </h2>
                    <span class="dash-panel-chip" data-report-count>
                        Menampilkan {{ $historiPembayaran->count() }} dari {{ $totalSemuaHistori }} transaksi
                    </span>
                </div>

                @if ($totalSemuaHistori > 0)
                    <form method="GET" action="{{ route('pensiunan.histori') }}" class="row g-2 align-items-end mb-3 no-print">
                        <div class="col-12 col-md-4">
                            <label for="filter-q" class="form-label small fw-semibold text-muted mb-1">Cari No. Referensi / Petugas</label>
                            <input
                                id="filter-q"
                                type="text"
                                name="q"
                                value="{{ $filters['q'] }}"
                                class="form-control dash-search-input"
                                placeholder="Cari no. referensi atau petugas..."
                                data-report-search
                            >
                        </div>

                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="filter-status" class="form-label small fw-semibold text-muted mb-1">Status</label>
                            <select id="filter-status" name="status" class="form-select dash-search-input" data-report-status>
                                <option value="all" @selected($filters['status'] === 'all')>Semua Status</option>
                                @foreach (HistoriPembayaran::STATUSES as $statusOption)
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

                @if ($historiPembayaran->isEmpty())
                    <div class="text-center text-muted py-5">
                        @if ($totalSemuaHistori === 0)
                            Belum ada histori pembayaran yang tersedia untuk akun Anda.
                        @else
                            Tidak ada catatan histori pembayaran yang sesuai dengan filter pencarian Anda.
                        @endif
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table dash-table">
                            <thead>
                                <tr>
                                    <th>No. Referensi</th>
                                    <th>Tanggal</th>
                                    <th>ID Perhitungan</th>
                                    <th>Rekening Terdaftar</th>
                                    <th>Petugas Keuangan</th>
                                    <th>Status</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($historiPembayaran as $row)
                                    @php
                                        $statusSlug = strtolower($row->status);
                                        $tanggalFmt = PensiunanPortalService::formatTanggal($row->tanggal);
                                        $jumlahFmt = PensiunanPortalService::formatRupiah($row->jumlah);
                                        $petugasLabel = $row->keuangan ? "{$row->keuangan->nama} (#{$row->id_keuangan})" : "#{$row->id_keuangan}";
                                        $searchText = implode(' ', [$row->no_referensi, $row->status, $petugasLabel]);
                                    @endphp
                                    <tr
                                        data-report-row
                                        data-search-text="{{ $searchText }}"
                                        data-ref="{{ $row->no_referensi }}"
                                        data-date="{{ $row->tanggal?->format('Y-m-d') }}"
                                        data-date-label="{{ $tanggalFmt }}"
                                        data-nip="{{ $pensiunan->nip }}"
                                        data-nama="{{ $pensiunan->nama }}"
                                        data-bank="{{ $pensiunan->nama_bank ?? '-' }}"
                                        data-rek="{{ $pensiunan->nomor_rekening ?? '-' }}"
                                        data-petugas="{{ $petugasLabel }}"
                                        data-status="{{ $statusSlug }}"
                                        data-status-label="{{ $row->status }}"
                                        data-jumlah-fmt="{{ $jumlahFmt }}"
                                    >
                                        <td class="fw-bold text-nowrap">{{ $row->no_referensi }}</td>
                                        <td class="text-nowrap">{{ $tanggalFmt }}</td>
                                        <td class="text-nowrap">#{{ $row->id_perhitungan }}</td>
                                        <td class="text-nowrap">{{ $pensiunan->nama_bank ?? '-' }} · {{ $pensiunan->nomor_rekening ?? '-' }}</td>
                                        <td class="text-nowrap">{{ $petugasLabel }}</td>
                                        <td>
                                            <span class="status-pill status-pill--{{ $statusSlug }}">{{ $row->status }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-nowrap">{{ $jumlahFmt }}</td>
                                        <td class="text-end no-print text-nowrap">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-dash-sm" data-receipt-open>
                                                    Lihat Slip
                                                </button>
                                                <a href="{{ route('pensiunan.histori.show', $row->id_pembayaran) }}" class="btn btn-outline-primary btn-dash-sm">
                                                    Cetak Slip
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="d-none" data-report-empty>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Tidak ada catatan histori pembayaran yang sesuai dengan filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            @include('pensiunan.partials.receipt-modal', ['pensiunan' => $pensiunan])
        @endif
    </div>
@endsection
