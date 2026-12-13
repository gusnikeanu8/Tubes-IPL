@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $transactions ??= $data['transactions'];

    $totalCount = count($transactions);
    $berhasilCount = count(array_filter($transactions, fn ($t) => $t['status'] === 'Berhasil'));
    $diprosesCount = count(array_filter($transactions, fn ($t) => $t['status'] === 'Diproses'));
    $gagalCount = count(array_filter($transactions, fn ($t) => $t['status'] === 'Gagal'));
@endphp

@extends('layouts.app')

@section('title', 'Daftar Histori Pembayaran - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'pembayaran',
        'namaPetugas' => $namaPetugas,
        'pendingBadge' => $diprosesCount + $gagalCount,
    ])
@endsection

@section('content')
    <div data-pembayaran-list>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Daftar Histori Pembayaran</h1>
                <p class="dash-subtitle">Pemantauan pencatatan histori pembayaran dana pensiun yang telah disimpan.</p>
            </div>

            <div class="dash-header-actions">
                <a href="{{ route('preview.keuangan.pembayaran.create') }}" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.75rem;">
                    <x-icon name="plus-circle" :size="18" />
                    <span>Catat Pembayaran Baru</span>
                </a>
            </div>
        </header>

        {{-- 4 Kartu Ringkas (Status Resmi PRD §8.3) --}}
        <section class="row g-3 mb-4" aria-label="Statistik pencatatan pembayaran">
            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--navy">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--success">
                            <x-icon name="wallet" :size="19" />
                        </div>
                        <p class="kpi-label">Total Tercatat</p>
                        <p class="kpi-value mb-1">{{ $totalCount }}</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Total catatan pembayaran</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--success">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--navy">
                            <x-icon name="check-circle" :size="19" />
                        </div>
                        <p class="kpi-label">Berhasil</p>
                        <p class="kpi-value mb-1">{{ $berhasilCount }}</p>
                        <p class="kpi-meta kpi-meta--up mb-0">Pembayaran tercatat selesai</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--amber">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--amber">
                            <x-icon name="clock" :size="19" />
                        </div>
                        <p class="kpi-label">Diproses</p>
                        <p class="kpi-value mb-1">{{ $diprosesCount }}</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Dalam status pemrosesan</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--ocean">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--ocean">
                            <x-icon name="alert-circle" :size="19" />
                        </div>
                        <p class="kpi-label">Gagal</p>
                        <p class="kpi-value mb-1 text-danger">{{ $gagalCount }}</p>
                        <p class="kpi-meta text-danger mb-0">Perlu pencatatan ulang</p>
                    </div>
                </article>
            </div>
        </section>

        {{-- Filter Bar (Tanpa kolom periode fiktif — filter tanggal aktual) --}}
        <section class="dash-panel mb-4" aria-label="Filter histori pembayaran">
            <div class="report-filter-bar">
                <div class="report-filter-search">
                    <div class="dash-search-box" style="min-height: 2.75rem;">
                        <x-icon name="search" :size="16" />
                        <input type="search" placeholder="Cari NIP, nama pensiunan, atau no. referensi..." aria-label="Cari histori pembayaran" data-pay-list-search>
                    </div>
                </div>

                <div class="report-filter-select">
                    <select class="form-select dash-input" style="min-height: 2.75rem;" aria-label="Filter status pembayaran" data-pay-list-status>
                        <option value="all">Semua Status</option>
                        <option value="berhasil">Berhasil</option>
                        <option value="diproses">Diproses</option>
                        <option value="gagal">Gagal</option>
                    </select>
                </div>

                <div class="report-filter-date">
                    <input type="date" class="form-control dash-input px-2" style="min-height: 2.75rem;" aria-label="Dari tanggal" data-pay-list-from>
                </div>

                <div class="report-filter-date">
                    <input type="date" class="form-control dash-input px-2" style="min-height: 2.75rem;" aria-label="Sampai tanggal" data-pay-list-to>
                </div>

                <button type="button" class="btn btn-outline-primary btn-dash-sm report-filter-reset" data-pay-list-reset>
                    <x-icon name="refresh" :size="16" />
                    <span>Reset</span>
                </button>
            </div>
        </section>

        {{-- Tabel Daftar Histori Pembayaran --}}
        <section class="dash-panel" aria-label="Tabel daftar histori pembayaran">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">
                    <x-icon name="history" :size="19" />
                    <span>Catatan Histori Pembayaran</span>
                </h2>
                <span class="dash-panel-chip" data-pay-list-count>Menampilkan {{ $totalCount }} dari {{ $totalCount }} data</span>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Referensi</th>
                            <th>NIP &amp; Nama Pensiunan</th>
                            <th>Rekening Terdaftar</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $index => $row)
                            @php
                                $statusSlug = strtolower($row['status']);
                                $needsFollowUp = in_array($statusSlug, ['diproses', 'gagal'], true);
                            @endphp
                            <tr
                                data-pay-list-row
                                data-date="{{ $row['tanggal_iso'] }}"
                                data-status="{{ $statusSlug }}"
                                data-search-text="{{ $row['nip'] . ' ' . $row['nama'] . ' ' . $row['no_referensi'] . ' ' . $row['nama_bank'] }}"
                            >
                                <td class="fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-bold text-nowrap">{{ $row['no_referensi'] }}</td>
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
                                <td class="text-end text-nowrap">
                                    <a
                                        href="{{ route('preview.keuangan.pembayaran.show', $row['id']) }}"
                                        class="btn {{ $needsFollowUp ? 'btn-warning' : 'btn-outline-primary' }} btn-dash-sm d-inline-flex align-items-center gap-1"
                                    >
                                        <span>{{ $needsFollowUp ? 'Tinjau' : 'Detail' }}</span>
                                        <x-icon name="chevron-right" :size="14" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="d-none" data-pay-list-empty>
                            <td colspan="8" class="text-center text-muted py-4">
                                Tidak ada catatan pembayaran yang sesuai dengan filter Anda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
