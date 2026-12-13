@php
    $namaPensiunan ??= auth()->user()->nama ?? 'Bambang Wijaya';

    $profil ??= [
        'nip' => '198501001',
        'nama' => $namaPensiunan,
        'golongan' => 'IV/a',
        'jabatan' => 'Kepala Grup Senior',
        'tanggal_masuk' => '01 Jan 1987',
        'tanggal_pensiunan' => '01 Jan 2020',
        'status' => 'Aktif',
        'nama_bank' => 'Bank Mandiri',
        'nomor_rekening' => '1000000001',
        'nama_pemilik_rekening' => $namaPensiunan,
    ];

    $perhitungan ??= [
        'masa_kerja' => 396,
        'masa_kerja_bulat' => 33,
        'pokok_fmt' => 'Rp 25.000.000',
        'tunjangan_fmt' => 'Rp 10.000.000',
        'total_upah_fmt' => 'Rp 35.000.000',
        'bulan_up' => 9,
        'faktor_up' => '2.00',
        'bulan_upmk' => 10,
        'faktor_upmk' => '1.00',
        'up_fmt' => 'Rp 630.000.000',
        'upmk_fmt' => 'Rp 350.000.000',
        'total_fmt' => 'Rp 980.000.000',
        'up_persen' => 64.3,
        'upmk_persen' => 35.7,
    ];

    $riwayatPenerimaan ??= [
        [
            'no_referensi' => 'TRX-000001',
            'tanggal_iso' => '2026-11-29',
            'tanggal' => '29 Nov 2026',
            'keterangan' => 'Pencairan Dana Pensiun (UP + UPMK)',
            'nama_bank' => $profil['nama_bank'],
            'nomor_rekening' => $profil['nomor_rekening'],
            'petugas' => 'Dinda Anggraini (#2001)',
            'status' => 'Berhasil',
            'jumlah_fmt' => 'Rp 980.000.000',
        ],
    ];

    $statusTerakhir = $riwayatPenerimaan[0] ?? null;
@endphp

@extends('layouts.app')

@section('title', 'Dashboard Pensiunan - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'dashboard',
        'namaPensiunan' => $namaPensiunan,
    ])
@endsection

@section('content')
    <div data-histori-page>
        {{-- Header --}}
        <header class="dash-header" id="ringkasan">
            <div>
                <h1 class="dash-greeting">Selamat datang, {{ $namaPensiunan }}</h1>
                <p class="dash-subtitle">NIP {{ $profil['nip'] }} · {{ $profil['jabatan'] }} (Gol. {{ $profil['golongan'] }})</p>
            </div>

            <div class="dash-header-actions">
                <span class="status-pill status-pill--berhasil py-2 px-3">
                    Status Kepesertaan: {{ $profil['status'] }}
                </span>
                <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" onclick="window.print()">
                    <x-icon name="printer" :size="18" />
                    <span>Cetak Ringkasan</span>
                </button>
            </div>
        </header>

        {{-- Baris 1: Hero Hak Pensiun + Kartu Rekening Penerima --}}
        <section class="row g-3 mb-4" aria-label="Ringkasan hak dan rekening pensiunan">
            <div class="col-12 col-lg-7">
                <article class="pension-hero-card">
                    <div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <span class="calc-preview-badge">Total Hak Dana Pensiun</span>
                            <span class="small opacity-75">Masa Kerja {{ $perhitungan['masa_kerja_bulat'] }} Tahun</span>
                        </div>

                        <div class="calc-total-amount mb-2" style="font-size: clamp(1.75rem, 2.8vw, 2.35rem);">
                            {{ $perhitungan['total_fmt'] }}
                        </div>

                        <div class="pension-split-bar mb-2" role="img" aria-label="Proporsi UP {{ $perhitungan['up_persen'] }}% dan UPMK {{ $perhitungan['upmk_persen'] }}%">
                            <div class="pension-split-up" style="width: {{ $perhitungan['up_persen'] }}%;"></div>
                            <div class="pension-split-upmk" style="width: {{ $perhitungan['upmk_persen'] }}%;"></div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2 small opacity-90 mb-3">
                            <span>● UP ({{ $perhitungan['up_persen'] }}%): <strong>{{ $perhitungan['up_fmt'] }}</strong></span>
                            <span>● UPMK ({{ $perhitungan['upmk_persen'] }}%): <strong>{{ $perhitungan['upmk_fmt'] }}</strong></span>
                        </div>
                    </div>

                    <div class="pension-stepper" aria-label="Tahapan pencairan dana">
                        <div class="pension-step is-done">
                            <span class="pension-step-dot">✓</span>
                            <div>
                                <div class="pension-step-title">Verifikasi HRD</div>
                                <div class="pension-step-sub">Data kepesertaan aktif</div>
                            </div>
                        </div>

                        <div class="pension-step is-done">
                            <span class="pension-step-dot">✓</span>
                            <div>
                                <div class="pension-step-title">Hitung UP &amp; UPMK</div>
                                <div class="pension-step-sub">Sesuai aturan masa kerja</div>
                            </div>
                        </div>

                        <div class="pension-step {{ ($statusTerakhir['status'] ?? '') === 'Berhasil' ? 'is-done' : '' }}">
                            <span class="pension-step-dot">{{ ($statusTerakhir['status'] ?? '') === 'Berhasil' ? '✓' : '3' }}</span>
                            <div>
                                <div class="pension-step-title">Pencairan Dana</div>
                                <div class="pension-step-sub">{{ $statusTerakhir ? $statusTerakhir['status'] . ' · ' . $statusTerakhir['tanggal'] : 'Menunggu pencairan' }}</div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-12 col-lg-5">
                <div class="dash-panel d-flex flex-column justify-content-between">
                    <div>
                        <div class="dash-panel-header mb-3">
                            <h2 class="dash-panel-title">
                                <x-icon name="credit-card" :size="19" />
                                <span>Rekening Bank Penerima</span>
                            </h2>
                            <span class="dash-panel-chip">Terdaftar</span>
                        </div>

                        <div class="payout-bank-card mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="payout-bank-chip" aria-hidden="true"></span>
                                <span class="small fw-semibold opacity-90">{{ $profil['nama_bank'] }}</span>
                            </div>

                            <div class="small opacity-75">Nomor Rekening</div>
                            <div class="payout-account-number mb-3">{{ $profil['nomor_rekening'] }}</div>

                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <div class="small opacity-75">Pemilik Rekening</div>
                                    <div class="fw-bold">{{ $profil['nama_pemilik_rekening'] }}</div>
                                </div>
                                <span class="calc-preview-badge">Terverifikasi</span>
                            </div>
                        </div>
                    </div>

                    <p class="small text-muted mb-0">
                        Dana pensiun ditransfer langsung ke rekening di atas. Hubungi HRD atau Divisi Keuangan bila terdapat perubahan rekening.
                    </p>
                </div>
            </div>
        </section>

        {{-- Baris 2: 3 Kartu Ringkas Kepegawaian --}}
        <section class="row g-3 mb-4" aria-label="Ringkasan informasi pensiunan">
            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--ocean">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--ocean">
                            <x-icon name="calendar" :size="20" />
                        </div>
                        <p class="kpi-label">Masa Kerja Terhitung</p>
                        <p class="kpi-value mb-1">{{ $perhitungan['masa_kerja_bulat'] }} Tahun</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">{{ $perhitungan['masa_kerja'] }} bulan ({{ $profil['tanggal_masuk'] }} – {{ $profil['tanggal_pensiunan'] }})</p>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--amber">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--amber">
                            <x-icon name="wallet" :size="20" />
                        </div>
                        <p class="kpi-label">Upah Dasar Terakhir</p>
                        <p class="kpi-value mb-1">{{ $perhitungan['total_upah_fmt'] }}</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Pokok {{ $perhitungan['pokok_fmt'] }} + Tunjangan {{ $perhitungan['tunjangan_fmt'] }}</p>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--success">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--success">
                            <x-icon name="check-circle" :size="20" />
                        </div>
                        <p class="kpi-label">Status Pencairan Terakhir</p>
                        <p class="kpi-value mb-1">{{ $statusTerakhir['status'] ?? 'Belum Dicairkan' }}</p>
                        <p class="kpi-meta kpi-meta--up mb-0">
                            {{ $statusTerakhir ? $statusTerakhir['no_referensi'] . ' · ' . $statusTerakhir['tanggal'] : 'Menunggu jadwal transfer' }}
                        </p>
                    </div>
                </article>
            </div>
        </section>

        {{-- Baris 3: Rincian Rumus UP/UPMK + Profil Data Pensiunan --}}
        <section class="row g-3 mb-4" aria-label="Rincian hak dan profil pensiunan">
            <div class="col-12 col-lg-6" id="rincian-hak">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="calculator" :size="19" />
                            <span>Rincian Perhitungan Hak Pensiun</span>
                        </h2>
                        <span class="dash-panel-chip">Transparansi Kalkulasi</span>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <div class="report-audit-box">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-navy">1. Uang Pesangon (UP)</span>
                                <span class="fw-bold text-navy">{{ $perhitungan['up_fmt'] }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ $perhitungan['total_upah_fmt'] }} × {{ $perhitungan['bulan_up'] }} bulan × faktor {{ $perhitungan['faktor_up'] }}
                            </div>
                        </div>

                        <div class="report-audit-box">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-navy">2. Uang Penghargaan Masa Kerja (UPMK)</span>
                                <span class="fw-bold text-navy">{{ $perhitungan['upmk_fmt'] }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ $perhitungan['total_upah_fmt'] }} × {{ $perhitungan['bulan_upmk'] }} bulan × faktor {{ $perhitungan['faktor_upmk'] }}
                            </div>
                        </div>

                        <div class="dash-highlight-bar mt-1">
                            <span>Total Hak Pensiun (UP + UPMK)</span>
                            <span class="fs-6 fw-bold text-navy">{{ $perhitungan['total_fmt'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6" id="profil-rekening">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="user" :size="19" />
                            <span>Profil Data Pensiunan</span>
                        </h2>
                        <span class="dash-panel-chip">NIP {{ $profil['nip'] }}</span>
                    </div>

                    <div class="payout-breakdown-row">
                        <span class="text-muted">Nama Lengkap</span>
                        <span class="fw-bold text-navy">{{ $profil['nama'] }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Golongan / Jabatan</span>
                        <span class="fw-semibold">{{ $profil['golongan'] }} · {{ $profil['jabatan'] }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Mulai Bekerja</span>
                        <span class="fw-semibold">{{ $profil['tanggal_masuk'] }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Pensiun</span>
                        <span class="fw-semibold">{{ $profil['tanggal_pensiunan'] }}</span>
                    </div>
                    <div class="payout-breakdown-row border-bottom-0">
                        <span class="text-muted">Bank &amp; No. Rekening</span>
                        <span class="fw-semibold">{{ $profil['nama_bank'] }} · {{ $profil['nomor_rekening'] }}</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Baris 4: Riwayat Penerimaan Dana --}}
        <section class="dash-panel" id="riwayat-penerimaan" aria-label="Riwayat penerimaan dana pensiun">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">
                    <x-icon name="history" :size="19" />
                    <span>Riwayat Penerimaan Dana Pensiun</span>
                </h2>
                <span class="dash-panel-chip">{{ count($riwayatPenerimaan) }} Transaksi</span>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>No. Referensi</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Rekening Tujuan</th>
                            <th>Status</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end no-print">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatPenerimaan as $row)
                            @php
                                $statusSlug = strtolower($row['status']);
                            @endphp
                            <tr
                                data-report-row
                                data-ref="{{ $row['no_referensi'] }}"
                                data-date="{{ $row['tanggal_iso'] }}"
                                data-date-label="{{ $row['tanggal'] }}"
                                data-nip="{{ $profil['nip'] }}"
                                data-nama="{{ $profil['nama'] }}"
                                data-bank="{{ $row['nama_bank'] }}"
                                data-rek="{{ $row['nomor_rekening'] }}"
                                data-petugas="{{ $row['petugas'] }}"
                                data-status="{{ $statusSlug }}"
                                data-status-label="{{ $row['status'] }}"
                                data-jumlah-fmt="{{ $row['jumlah_fmt'] }}"
                            >
                                <td class="fw-bold text-nowrap">{{ $row['no_referensi'] }}</td>
                                <td class="text-nowrap">{{ $row['tanggal'] }}</td>
                                <td>{{ $row['keterangan'] }}</td>
                                <td class="text-nowrap">{{ $row['nama_bank'] }} · {{ $row['nomor_rekening'] }}</td>
                                <td>
                                    <span class="status-pill status-pill--{{ $statusSlug }}">{{ $row['status'] }}</span>
                                </td>
                                <td class="text-end fw-bold text-nowrap">{{ $row['jumlah_fmt'] }}</td>
                                <td class="text-end no-print">
                                    <button type="button" class="btn btn-outline-primary btn-dash-sm" data-receipt-open>
                                        Lihat Slip
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada riwayat pencairan dana untuk akun ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Modal Slip Bukti Penerimaan (reuses histori.js modal handler) --}}
        <div class="report-modal-backdrop d-none no-print" data-receipt-modal role="dialog" aria-modal="true" aria-labelledby="pensionReceiptTitle">
            <div class="report-modal-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h3 id="pensionReceiptTitle" class="h5 fw-bold text-navy mb-0">Slip Penerimaan Dana Pensiun</h3>
                        <div class="small text-muted" data-receipt-ref>TRX-000001</div>
                    </div>
                    <button type="button" class="report-modal-close" aria-label="Tutup modal slip" data-receipt-close>
                        <x-icon name="x" :size="18" />
                    </button>
                </div>

                <div class="payout-bank-card mb-3">
                    <div class="small opacity-75">Dana Diterima</div>
                    <div class="h4 fw-bold mb-1" style="color: var(--color-golden-amber);" data-receipt-jumlah>Rp 980.000.000</div>
                    <div class="small opacity-75">Status: <strong class="text-white" data-receipt-status>Berhasil</strong></div>
                </div>

                <div class="mb-3">
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Pencairan</span>
                        <span class="fw-semibold" data-receipt-date>29 Nov 2026</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Nama Pensiunan</span>
                        <span class="fw-semibold" data-receipt-nama>{{ $profil['nama'] }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">NIP</span>
                        <span class="fw-semibold" data-receipt-nip>{{ $profil['nip'] }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Rekening Tujuan</span>
                        <span class="fw-semibold"><span data-receipt-bank>{{ $profil['nama_bank'] }}</span> · <span data-receipt-rek>{{ $profil['nomor_rekening'] }}</span></span>
                    </div>
                    <div class="payout-breakdown-row border-bottom-0">
                        <span class="text-muted">Petugas Keuangan</span>
                        <span class="fw-semibold" data-receipt-petugas>Dinda Anggraini (#2001)</span>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.5rem;" data-receipt-close>
                        Tutup
                    </button>
                    <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.5rem;" onclick="window.print()">
                        <x-icon name="printer" :size="16" />
                        <span>Cetak Slip</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
