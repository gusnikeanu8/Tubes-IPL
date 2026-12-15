@php
    $isPreview = request()->routeIs('preview.hrd.*');
    $namaHrd ??= $name ?? (auth()->user()->nama ?? 'Bunga Cempaka');
    $data = $isPreview ? require resource_path('views/hrd/partials/preview_data.php') : [];

    $summary ??= $data['summary'] ?? ['total_pensiunan' => 0, 'aktif_count' => 0, 'pensiun_count' => 0];
    $verifikasiSummary ??= $data['verifikasi_summary'] ?? [
        'menunggu_count' => 0, 'disetujui_count' => 0, 'ditolak_count' => 0, 'total_count' => 0,
    ];
    $antreanVerifikasi ??= $data['antrean_verifikasi'] ?? collect();
    $pensiunanBaru ??= $data['pensiunan_baru'] ?? collect();
    $jumlahVerifikasiMenunggu ??= $data['jumlah_verifikasi_menunggu'] ?? 0;
    $jumlahNotifikasiBelumDibaca ??= $data['jumlah_notifikasi_belum_dibaca'] ?? 0;

    $verifikasiUrl = route('preview.hrd.verifikasi.index');
    $rekeningUrl = $isPreview
        ? route('preview.hrd.rekening.index')
        : route('hrd.rekening.index');
    $notifikasiUrl = \Illuminate\Support\Facades\Route::has('preview.hrd.notifikasi.index')
        ? route('preview.hrd.notifikasi.index')
        : url('/preview/hrd/notifikasi');
    $pensiunanIndexUrl = $isPreview ? route('preview.hrd.pensiunan.index') : route('hrd.pensiunan.index');
    $tambahPensiunanUrl = $isPreview
        ? route('preview.hrd.pensiunan.index', ['open' => 'tambah'])
        : route('hrd.pensiunan.index', ['open' => 'tambah']);
@endphp

@extends('layouts.app')

@section('title', 'Dashboard HRD - JM RetirePlan')

@section('sidebar')
    @include('hrd.partials.sidebar', [
        'activeMenu' => 'dashboard',
        'namaHrd' => $namaHrd,
        'jumlahVerifikasiMenunggu' => $jumlahVerifikasiMenunggu,
        'jumlahNotifikasiBelumDibaca' => $jumlahNotifikasiBelumDibaca,
    ])
@endsection

@section('content')
    {{-- Header Sambutan --}}
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Selamat datang, {{ $namaHrd }}</h1>
            <p class="dash-subtitle">Ringkasan data kepesertaan, rekening, dan verifikasi berkas pensiunan PT Jasa Marga (Persero) Tbk.</p>
        </div>

        <div class="dash-header-actions flex-wrap">
            <x-hrd-bell-link :count="$jumlahNotifikasiBelumDibaca" :available="$isPreview" />

            <a href="{{ $verifikasiUrl }}" class="btn btn-outline-primary btn-login-outline px-3">
                <x-icon name="file-text" :size="17" />
                <span>Tinjau Verifikasi ({{ $jumlahVerifikasiMenunggu }}){{ $isPreview ? '' : ' - Pratinjau' }}</span>
            </a>

            <a href="{{ $tambahPensiunanUrl }}" class="btn btn-warning btn-login-primary px-3">
                <x-icon name="plus-circle" :size="17" />
                <span>Tambah Pensiunan</span>
            </a>
        </div>
    </header>

    @unless ($isPreview)
        <div class="alert alert-info" role="note">
            Verifikasi berkas dan pusat notifikasi masih pratinjau; perubahan di sana belum disimpan ke database.
        </div>
    @endunless

    {{-- 3 Kartu KPI Utama (Tanpa Grafik) --}}
    <section class="row g-3 mb-4" aria-label="Ringkasan data pensiunan HRD">
        <div class="col-12 col-md-4">
            <article class="kpi-card kpi-card--navy">
                <div>
                    <div class="kpi-icon-badge kpi-icon-badge--navy">
                        <x-icon name="users" :size="20" />
                    </div>
                    <p class="kpi-label">Total Pensiunan</p>
                    <p class="kpi-value">{{ $summary['total_pensiunan'] }}</p>
                    <p class="kpi-meta kpi-meta--warn mb-0">Total peserta tercatat di sistem</p>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-4">
            <article class="kpi-card kpi-card--success">
                <div>
                    <div class="kpi-icon-badge kpi-icon-badge--success">
                        <x-icon name="check-circle" :size="20" />
                    </div>
                    <p class="kpi-label">Status Aktif</p>
                    <p class="kpi-value">{{ $summary['aktif_count'] }}</p>
                    <p class="kpi-meta kpi-meta--up mb-0">Peserta berstatus Aktif</p>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-4">
            <article class="kpi-card kpi-card--amber">
                <div>
                    <div class="kpi-icon-badge kpi-icon-badge--amber">
                        <x-icon name="user" :size="20" />
                    </div>
                    <p class="kpi-label">Status Pensiun</p>
                    <p class="kpi-value">{{ $summary['pensiun_count'] }}</p>
                    <p class="kpi-meta kpi-meta--warn mb-0">Peserta berstatus Pensiun</p>
                </div>
            </article>
        </div>
    </section>

    {{-- Baris 2 (E11 / Fitur Tambahan C): Status Verifikasi Berkas & Antrean Verifikasi Berkas Baru --}}
    <section class="row g-3 mb-4" aria-label="Ringkasan dan antrean verifikasi berkas">
        <div class="col-12 col-xl-5">
            <div class="dash-panel d-flex flex-column justify-content-between">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="file-text" :size="19" />
                        <span>Status Verifikasi Berkas</span>
                    </h2>
                    <span class="dash-panel-chip">Total {{ $verifikasiSummary['total_count'] }} Berkas</span>
                </div>

                <div class="row g-2">
                    <div class="col-4">
                        <div class="queue-status-box">
                            <div class="small fw-bold text-navy mb-1">Menunggu</div>
                            <div class="queue-status-count hrd-count-warn">{{ $verifikasiSummary['menunggu_count'] }}</div>
                            <div class="text-muted small mt-1">Perlu tinjauan</div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="queue-status-box">
                            <div class="small fw-bold text-navy mb-1">Disetujui</div>
                            <div class="queue-status-count hrd-count-success">{{ $verifikasiSummary['disetujui_count'] }}</div>
                            <div class="text-muted small mt-1">Berkas valid</div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="queue-status-box">
                            <div class="small fw-bold text-navy mb-1">Ditolak</div>
                            <div class="queue-status-count text-danger">{{ $verifikasiSummary['ditolak_count'] }}</div>
                            <div class="text-muted small mt-1">Perlu revisi</div>
                        </div>
                    </div>
                </div>

                <div class="dash-highlight-bar">
                    <span>{{ $jumlahVerifikasiMenunggu }} berkas menunggu verifikasi HRD</span>
                    <a href="{{ $verifikasiUrl }}" class="dash-panel-link">Tinjau →</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="clock" :size="19" />
                        <span>Antrean Verifikasi Berkas Baru</span>
                    </h2>
                    <a href="{{ $verifikasiUrl }}" class="dash-panel-link">Lihat Semua →</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    @forelse ($antreanVerifikasi as $berkas)
                        <div class="period-row-card">
                            <div class="min-w-0">
                                <div class="fw-bold text-navy text-truncate">{{ $berkas['nama'] }}</div>
                                <div class="text-muted small">
                                    NIP {{ $berkas['nip'] }} · {{ $berkas['jenis_berkas'] }} ·
                                    <x-indonesian-date :date="$berkas['tanggal_diajukan'] ?? null" />
                                </div>
                            </div>
                            <x-hrd-verifikasi-pill :status="$berkas['status']" />
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            Belum ada berkas verifikasi.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Baris 3 (E11 / Fitur Tambahan C): Pensiunan Baru Terdaftar & Aksi Cepat --}}
    <section class="row g-3" aria-label="Pensiunan baru terdaftar dan aksi cepat">
        <div class="col-12 col-xl-7">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="users" :size="19" />
                        <span>Pensiunan Baru Terdaftar</span>
                    </h2>
                    <a href="{{ $pensiunanIndexUrl }}" class="dash-panel-link">Buka Direktori →</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    @forelse ($pensiunanBaru as $item)
                        <div class="period-row-card">
                            <div class="min-w-0">
                                <div class="fw-bold text-navy text-truncate">{{ $item['nama'] }}</div>
                                <div class="text-muted small">
                                    NIP {{ $item['nip'] }} · Gol. {{ $item['golongan'] }} · Tgl Pensiun:
                                    <x-indonesian-date :date="$item['tanggal_pensiunan'] ?? null" />
                                </div>
                            </div>
                            <x-hrd-status-pill :status="$item['status']" />
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            Data pensiunan tidak ditemukan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="grid" :size="19" />
                        <span>Aksi Cepat</span>
                    </h2>
                    <span class="dash-panel-chip">Pintasan HRD</span>
                </div>

                <div class="d-flex flex-column gap-2">
                    <a href="{{ $pensiunanIndexUrl }}" class="hrd-quick-link">
                        <span class="hrd-quick-icon">
                            <x-icon name="users" :size="18" />
                        </span>
                        <span class="min-w-0 flex-grow-1">
                            <span class="d-block fw-bold text-navy">Data Pensiunan</span>
                            <span class="d-block small text-muted">Cari, tambah, edit, hapus, atau ubah status</span>
                        </span>
                        <x-icon name="chevron-right" :size="17" />
                    </a>

                    <a href="{{ $rekeningUrl }}" class="hrd-quick-link">
                        <span class="hrd-quick-icon">
                            <x-icon name="credit-card" :size="18" />
                        </span>
                        <span class="min-w-0 flex-grow-1">
                            <span class="d-block fw-bold text-navy">Rekening Pensiunan</span>
                            <span class="d-block small text-muted">Lihat dan perbarui data rekening peserta</span>
                        </span>
                        <x-icon name="chevron-right" :size="17" />
                    </a>

                    <a href="{{ $notifikasiUrl }}" class="hrd-quick-link">
                        <span class="hrd-quick-icon">
                            <x-icon name="bell" :size="18" />
                        </span>
                        <span class="min-w-0 flex-grow-1">
                            <span class="d-block fw-bold text-navy">Pusat Notifikasi{{ $isPreview ? '' : ' (Pratinjau)' }}</span>
                            <span class="d-block small text-muted">{{ $jumlahNotifikasiBelumDibaca }} notifikasi belum dibaca</span>
                        </span>
                        <x-icon name="chevron-right" :size="17" />
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
