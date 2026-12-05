@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $daftarHistori ??= $data['transactions'];

    $totalCount = count($daftarHistori);
    $berhasilList = array_filter($daftarHistori, fn ($r) => $r['status'] === 'Berhasil');
    $berhasilCount = count($berhasilList);
    $diprosesCount = count(array_filter($daftarHistori, fn ($r) => $r['status'] === 'Diproses'));
    $gagalCount = count(array_filter($daftarHistori, fn ($r) => $r['status'] === 'Gagal'));
    $totalRealisasiFmt = 'Rp ' . number_format(array_sum(array_column($berhasilList, 'jumlah')), 0, ',', '.');
@endphp

@extends('layouts.app')

@section('title', 'Laporan Histori Pembayaran - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'laporan',
        'namaPetugas' => $namaPetugas,
    ])
@endsection

@section('content')
    <div data-histori-page>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Laporan Histori Pembayaran</h1>
                <p class="dash-subtitle">Rekapitulasi catatan pembayaran dana pensiun dan arsip transaksi Divisi Keuangan.</p>
            </div>

            <div class="dash-header-actions">
                <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" data-print-report>
                    <x-icon name="printer" :size="18" />
                    <span>Cetak Dokumen Laporan</span>
                </button>
            </div>
        </header>

        {{-- Baris 1: Total Tercatat Berhasil + Distribusi Status --}}
        <section class="row g-3 mb-4" aria-label="Ringkasan laporan pembayaran">
            <div class="col-12 col-lg-5">
                <article class="hero-disbursed-card">
                    <div>
                        <div class="small fw-bold text-uppercase opacity-75 mb-2" style="letter-spacing: 0.06em;">Total Nominal Status Berhasil</div>
                        <div class="hero-disbursed-amount mb-2">{{ $totalRealisasiFmt }}</div>
                        <p class="small opacity-75 mb-0">Total akumulasi nominal pembayaran yang berstatus Berhasil.</p>
                    </div>
                    <div class="hero-disbursed-footer">
                        <span class="opacity-75">Total Catatan Berhasil:</span>
                        <span class="fw-bold">{{ $berhasilCount }} Transaksi</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-lg-7">
                <div class="dash-panel d-flex flex-column justify-content-between">
                    <div class="dash-panel-header mb-3">
                        <h2 class="dash-panel-title">
                            <x-icon name="bar-chart" :size="19" />
                            <span>Distribusi Status Pembayaran</span>
                        </h2>
                        <span class="dash-panel-chip">Ringkasan Status</span>
                    </div>

                    <div class="row g-2">
                        <div class="col-6 col-sm-3">
                            <div class="queue-status-box">
                                <div class="small fw-bold text-navy mb-1">Total</div>
                                <div class="queue-status-count text-navy">{{ $totalCount }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Data tercatat</div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-3">
                            <div class="queue-status-box">
                                <div class="small fw-bold text-navy mb-1">Berhasil</div>
                                <div class="queue-status-count" style="color: var(--color-success);">{{ $berhasilCount }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Selesai dicatat</div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-3">
                            <div class="queue-status-box">
                                <div class="small fw-bold text-navy mb-1">Diproses</div>
                                <div class="queue-status-count" style="color: var(--color-golden-amber);">{{ $diprosesCount }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Sedang diproses</div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-3">
                            <div class="queue-status-box">
                                <div class="small fw-bold text-navy mb-1">Gagal</div>
                                <div class="queue-status-count text-danger">{{ $gagalCount }}</div>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Perlu tindak lanjut</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Baris 2: Filter & Arsip Riwayat Pembayaran Pensiunan --}}
        <section class="dash-panel" aria-label="Arsip riwayat pembayaran pensiunan">
            <div class="dash-panel-header flex-wrap">
                <div>
                    <h2 class="dash-panel-title">
                        <x-icon name="history" :size="19" />
                        <span>Arsip Histori Pembayaran Pensiunan</span>
                    </h2>
                    <p class="small text-muted mb-0 mt-1" data-report-count>
                        Menampilkan {{ $totalCount }} dari {{ $totalCount }} data
                    </p>
                </div>
            </div>

            <div class="mb-3 report-filter-bar">
                <div class="report-filter-search">
                    <div class="dash-search-box" style="min-height: 2.75rem;">
                        <x-icon name="search" :size="16" />
                        <input type="search" placeholder="Cari referensi, nama, atau NIP..." aria-label="Cari transaksi laporan" data-report-search>
                    </div>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter status transaksi" data-report-status>
                        <option value="all">Semua Status</option>
                        <option value="berhasil">Berhasil</option>
                        <option value="diproses">Diproses</option>
                        <option value="gagal">Gagal</option>
                    </select>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter bank terdaftar" data-report-bank>
                        <option value="all">Semua Bank</option>
                        <option value="bank mandiri">Bank Mandiri</option>
                        <option value="bri">BRI</option>
                        <option value="bni">BNI</option>
                        <option value="bca">BCA</option>
                    </select>
                </div>

                <div class="report-filter-date">
                    <input type="date" class="form-control dash-input px-2" style="min-height: 2.75rem;" aria-label="Dari tanggal" data-report-from>
                </div>

                <div class="report-filter-date">
                    <input type="date" class="form-control dash-input px-2" style="min-height: 2.75rem;" aria-label="Sampai tanggal" data-report-to>
                </div>

                <button type="button" class="btn btn-outline-primary btn-dash-sm report-filter-reset" title="Reset filter" aria-label="Reset filter laporan" data-report-reset>
                    <x-icon name="refresh" :size="16" />
                    <span>Reset</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>No. Referensi</th>
                            <th>NIP &amp; Nama Pensiunan</th>
                            <th>Rekening Terdaftar</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Petugas</th>
                            <th class="text-end no-print">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarHistori as $row)
                            @php
                                $statusSlug = strtolower($row['status']);
                            @endphp
                            <tr
                                data-report-row
                                data-ref="{{ $row['no_referensi'] }}"
                                data-date="{{ $row['tanggal_iso'] }}"
                                data-date-label="{{ $row['tanggal'] }}"
                                data-nip="{{ $row['nip'] }}"
                                data-nama="{{ $row['nama'] }}"
                                data-bank="{{ $row['nama_bank'] }}"
                                data-rek="{{ $row['nomor_rekening'] }}"
                                data-petugas="{{ $row['petugas'] }}"
                                data-status="{{ $statusSlug }}"
                                data-status-label="{{ $row['status'] }}"
                                data-jumlah-fmt="{{ $row['jumlah_fmt'] }}"
                                data-search-text="{{ $row['no_referensi'] . ' ' . $row['nip'] . ' ' . $row['nama'] . ' ' . $row['nama_bank'] }}"
                            >
                                <td class="fw-bold text-nowrap">{{ $row['no_referensi'] }}</td>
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
                                Tidak ada data histori pembayaran yang sesuai dengan filter laporan Anda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
