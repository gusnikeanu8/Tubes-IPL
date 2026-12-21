@php
    use App\Models\RekapPencairan;
    use App\Services\PensiunanPortalService;

    $pensiunan ??= null;
    $gaji ??= null;
    $perhitunganTerbaru ??= null;
    $estimasiMasaKerja ??= null;
    $pencairanTerakhir ??= null;
    $rekapPencairan ??= collect();
    $ringkasanPencairan ??= ['count_total' => $rekapPencairan->count()];
    $proporsi ??= ['up_persen' => 0.0, 'upmk_persen' => 0.0];

    $namaPensiunan = $pensiunan?->nama ?? ($namaPensiunan ?? (auth()->user()?->nama ?? 'Peserta Pensiunan'));
    $statusKepesertaan = $pensiunan?->status ?? 'Belum Terdaftar';
    $statusKepesertaanSlug = strtolower($statusKepesertaan) === 'aktif' ? 'aktif' : 'menunggu';
    $jumlahHistori = $ringkasanPencairan['count_total'] ?? 0;
    $ringkasanBerkas ??= ['total' => 0, 'menunggu' => 0, 'disetujui' => 0, 'ditolak' => 0, 'terunggah_unik' => 0, 'wajib_total' => 5];
    $jumlahBerkasMenunggu ??= $ringkasanBerkas['menunggu'] ?? 0;

    $masaKerjaBulat = $perhitunganTerbaru?->masa_kerja_bulat ?? ($estimasiMasaKerja['tahun_bulat'] ?? null);
    $masaKerjaBulan = $perhitunganTerbaru?->masa_kerja ?? ($estimasiMasaKerja['total_bulan'] ?? null);

    $totalUpah = $perhitunganTerbaru?->total_upah ?? $gaji?->total;
    $sudahDiekspor = ($pencairanTerakhir?->status ?? '') === RekapPencairan::STATUS_DIEKSPOR;
@endphp

@extends('layouts.app')

@section('title', 'Dashboard Pensiunan - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'dashboard',
        'namaPensiunan' => $namaPensiunan,
        'jumlahHistori' => $jumlahHistori,
        'jumlahBerkasMenunggu' => $jumlahBerkasMenunggu,
    ])
@endsection

@section('content')
    <div data-histori-page>
        <header class="dash-header" id="ringkasan">
            <div>
                <h1 class="dash-greeting">Selamat datang, {{ $namaPensiunan }}</h1>
                <p class="dash-subtitle">
                    @if ($pensiunan)
                        NIP {{ $pensiunan->nip }} · {{ $gaji?->jabatan ?? 'Peserta Pensiunan' }} (Gol. {{ $pensiunan->golongan }})
                    @else
                        Akun Anda belum terhubung dengan data kepesertaan pensiunan
                    @endif
                </p>
            </div>

            <div class="dash-header-actions no-print">
                <span class="status-pill status-pill--{{ $statusKepesertaanSlug }} py-2 px-3">
                    Status Kepesertaan: {{ $statusKepesertaan }}
                </span>
                <button type="button" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;" onclick="window.print()">
                    <x-icon name="printer" :size="18" />
                    <span>Cetak Ringkasan</span>
                </button>
            </div>
        </header>

        @if (! $pensiunan)
            <div class="alert alert-warning d-flex align-items-start gap-2 mb-4" role="alert">
                <x-icon name="alert-circle" :size="20" class="flex-shrink-0 mt-1" />
                <div>
                    <strong>Data Kepesertaan Belum Terhubung</strong>
                    <div class="small">
                        Akun pengguna <strong>{{ auth()->user()?->email ?? 'Pratinjau' }}</strong> belum tertaut dengan data pensiunan pada sistem. Silakan hubungi bagian HRD untuk melengkapi tautan NIP Anda.
                    </div>
                </div>
            </div>
        @else
            {{-- Baris 1: Hero Hak Pensiun + Kartu Rekening Terdaftar --}}
            <section class="row g-3 mb-4" aria-label="Ringkasan hak dan rekening pensiunan">
                <div class="col-12 col-lg-7">
                    <article class="pension-hero-card">
                        <div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <span class="calc-preview-badge">Total Hak Dana Pensiun</span>
                                <span class="small opacity-75">
                                    {{ $masaKerjaBulat !== null ? "Masa Kerja {$masaKerjaBulat} Tahun" : 'Masa kerja belum tersedia' }}
                                </span>
                            </div>

                            @if ($perhitunganTerbaru)
                                <div class="calc-total-amount mb-2" style="font-size: clamp(1.75rem, 2.8vw, 2.35rem);">
                                    {{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->total) }}
                                </div>

                                <div class="pension-split-bar mb-2" role="img" aria-label="Proporsi UP {{ $proporsi['up_persen'] }}% dan UPMK {{ $proporsi['upmk_persen'] }}%">
                                    <div class="pension-split-up" style="width: {{ $proporsi['up_persen'] }}%;"></div>
                                    <div class="pension-split-upmk" style="width: {{ $proporsi['upmk_persen'] }}%;"></div>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between gap-2 small opacity-90 mb-3">
                                    <span>● UP ({{ $proporsi['up_persen'] }}%): <strong>{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->up) }}</strong></span>
                                    <span>● UPMK ({{ $proporsi['upmk_persen'] }}%): <strong>{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->upmk) }}</strong></span>
                                </div>
                            @else
                                <div class="calc-total-amount mb-2" style="font-size: clamp(1.5rem, 2.4vw, 2rem);">
                                    Belum Dihitung
                                </div>
                                <p class="small opacity-75 mb-3">
                                    Perhitungan dana pensiun (UP &amp; UPMK) belum dicatat oleh Divisi Keuangan untuk NIP {{ $pensiunan->nip }}.
                                </p>
                            @endif
                        </div>

                        <div class="pension-stepper" aria-label="Tahapan pengajuan pencairan dana pensiun">
                            <div class="pension-step is-done">
                                <span class="pension-step-dot">✓</span>
                                <div>
                                    <div class="pension-step-title">Validasi HRD</div>
                                    <div class="pension-step-sub">Status: {{ $pensiunan->status }}</div>
                                </div>
                            </div>

                            <div class="pension-step {{ $perhitunganTerbaru ? 'is-done' : '' }}">
                                <span class="pension-step-dot">{{ $perhitunganTerbaru ? '✓' : '2' }}</span>
                                <div>
                                    <div class="pension-step-title">Hitung UP &amp; UPMK</div>
                                    <div class="pension-step-sub">
                                        {{ $perhitunganTerbaru ? PensiunanPortalService::formatTanggal($perhitunganTerbaru->tanggal) : 'Menunggu perhitungan' }}
                                    </div>
                                </div>
                            </div>

                            <div class="pension-step {{ $pencairanTerakhir ? 'is-done' : '' }}">
                                <span class="pension-step-dot">{{ $pencairanTerakhir ? '✓' : '3' }}</span>
                                <div>
                                    <div class="pension-step-title">Rekap ke Kantor Pusat</div>
                                    <div class="pension-step-sub">
                                        {{ $pencairanTerakhir ? $pencairanTerakhir->status . ' · ' . PensiunanPortalService::formatPeriode($pencairanTerakhir->periode_bulan) : 'Belum masuk rekap' }}
                                    </div>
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
                                    <span>Rekening Bank Terdaftar</span>
                                </h2>
                                <span class="dash-panel-chip">
                                    {{ $pensiunan->nomor_rekening ? 'Terdaftar' : 'Belum Lengkap' }}
                                </span>
                            </div>

                            <div class="payout-bank-card mb-3">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="payout-bank-chip" aria-hidden="true"></span>
                                    <span class="small fw-semibold opacity-90">{{ $pensiunan->nama_bank ?? 'Bank Belum Diisi' }}</span>
                                </div>

                                <div class="small opacity-75">Nomor Rekening</div>
                                <div class="payout-account-number mb-3">{{ $pensiunan->nomor_rekening ?? '-' }}</div>

                                <div class="d-flex justify-content-between align-items-end gap-2">
                                    <div class="min-w-0">
                                        <div class="small opacity-75">Pemilik Rekening</div>
                                        <div class="fw-bold text-truncate">{{ $pensiunan->nama_pemilik_rekening ?? $pensiunan->nama }}</div>
                                    </div>
                                    <span class="calc-preview-badge flex-shrink-0">Arsip HRD</span>
                                </div>
                            </div>
                        </div>

                        <p class="small text-muted mb-0">
                            Informasi rekening ini tercatat pada data HRD sebagai acuan rekap pencairan yang dikirimkan Divisi Keuangan cabang ke Kantor Pusat. Hubungi HRD bila terdapat perubahan rekening.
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
                            <p class="kpi-value mb-1">
                                {{ $masaKerjaBulat !== null ? $masaKerjaBulat . ' Tahun' : '-' }}
                            </p>
                            <p class="kpi-meta kpi-meta--warn mb-0">
                                @if ($masaKerjaBulan !== null)
                                    {{ $masaKerjaBulan }} bulan ({{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_masuk) }} – {{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_pensiunan) }})
                                @else
                                    Tanggal masuk kerja belum tercatat
                                @endif
                            </p>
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
                            <p class="kpi-value mb-1">
                                {{ $totalUpah !== null ? PensiunanPortalService::formatRupiah($totalUpah) : 'Belum Tersedia' }}
                            </p>
                            <p class="kpi-meta kpi-meta--warn mb-0">
                                @if ($gaji)
                                    Pokok {{ PensiunanPortalService::formatRupiah($gaji->pokok) }} + Tunjangan {{ PensiunanPortalService::formatRupiah($gaji->tunjangan) }}
                                @else
                                    Data gaji pensiun belum tercatat
                                @endif
                            </p>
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
                            <p class="kpi-value mb-1">{{ $pencairanTerakhir?->status ?? 'Belum Tersedia' }}</p>
                            <p class="kpi-meta {{ $sudahDiekspor ? 'kpi-meta--up' : 'kpi-meta--warn' }} mb-0">
                                @if ($pencairanTerakhir)
                                    Periode {{ PensiunanPortalService::formatPeriode($pencairanTerakhir->periode_bulan) }} · {{ PensiunanPortalService::formatTanggal($pencairanTerakhir->tanggal_disetujui) }}
                                @else
                                    Belum masuk daftar rekap pencairan
                                @endif
                            </p>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Baris 3: Ringkasan Rincian UP/UPMK + Profil Data Pensiunan --}}
            <section class="row g-3 mb-4" aria-label="Rincian hak dan profil pensiunan">
                <div class="col-12 col-lg-6" id="rincian-hak">
                    <div class="dash-panel">
                        <div class="dash-panel-header">
                            <h2 class="dash-panel-title">
                                <x-icon name="calculator" :size="19" />
                                <span>Rincian Perhitungan Hak Pensiun</span>
                            </h2>
                            <a href="{{ route('pensiunan.perhitungan') }}" class="dash-panel-chip text-decoration-none no-print">
                                Lihat Detail
                            </a>
                        </div>

                        @if ($perhitunganTerbaru)
                            <div class="d-flex flex-column gap-2">
                                <div class="report-audit-box">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-navy">1. Uang Pesangon (UP)</span>
                                        <span class="fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->up) }}</span>
                                    </div>
                                    <div class="small text-muted">
                                        {{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->total_upah) }} × {{ $perhitunganTerbaru->bulan_up }} bulan × faktor {{ number_format((float) $perhitunganTerbaru->faktor_up, 2, '.', '') }}
                                    </div>
                                </div>

                                <div class="report-audit-box">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-navy">2. Uang Penghargaan Masa Kerja (UPMK)</span>
                                        <span class="fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->upmk) }}</span>
                                    </div>
                                    <div class="small text-muted">
                                        {{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->total_upah) }} × {{ $perhitunganTerbaru->bulan_upmk }} bulan × faktor {{ number_format((float) $perhitunganTerbaru->faktor_upmk, 2, '.', '') }}
                                    </div>
                                </div>

                                <div class="dash-highlight-bar mt-1">
                                    <span>Total Dana Pensiun (UP + UPMK)</span>
                                    <span class="fs-6 fw-bold text-navy">{{ PensiunanPortalService::formatRupiah($perhitunganTerbaru->total) }}</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <p class="mb-2">Hasil perhitungan dana pensiun belum tersedia.</p>
                                <a href="{{ route('pensiunan.perhitungan') }}" class="btn btn-outline-primary btn-dash-sm no-print">
                                    Cek Informasi Aturan &amp; Masa Kerja
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-lg-6" id="profil-rekening">
                    <div class="dash-panel">
                        <div class="dash-panel-header">
                            <h2 class="dash-panel-title">
                                <x-icon name="user" :size="19" />
                                <span>Profil Data Pensiunan</span>
                            </h2>
                            <a href="{{ route('pensiunan.profil') }}" class="dash-panel-chip text-decoration-none no-print">
                                Profil Lengkap
                            </a>
                        </div>

                        <div class="payout-breakdown-row">
                            <span class="text-muted">Nama Lengkap</span>
                            <span class="fw-bold text-navy">{{ $pensiunan->nama }}</span>
                        </div>
                        <div class="payout-breakdown-row">
                            <span class="text-muted">Golongan / Jabatan</span>
                            <span class="fw-semibold">{{ $pensiunan->golongan }} · {{ $gaji?->jabatan ?? '-' }}</span>
                        </div>
                        <div class="payout-breakdown-row">
                            <span class="text-muted">Tanggal Mulai Bekerja</span>
                            <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_masuk) }}</span>
                        </div>
                        <div class="payout-breakdown-row">
                            <span class="text-muted">Tanggal Pensiun</span>
                            <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_pensiunan) }}</span>
                        </div>
                        <div class="payout-breakdown-row border-bottom-0">
                            <span class="text-muted">Bank &amp; No. Rekening</span>
                            <span class="fw-semibold">{{ $pensiunan->nama_bank ?? '-' }} · {{ $pensiunan->nomor_rekening ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Baris 4: Status Pemberkasan & Verifikasi HRD --}}
            <section class="dash-panel mb-4 no-print" id="status-pemberkasan" aria-label="Status pemberkasan pensiunan">
                <div class="dash-panel-header flex-wrap">
                    <h2 class="dash-panel-title">
                        <x-icon name="file-text" :size="19" />
                        <span>Pemberkasan &amp; Verifikasi HRD</span>
                    </h2>
                    <div class="d-flex align-items-center gap-2">
                        <span class="dash-panel-chip">
                            {{ $ringkasanBerkas['terunggah_unik'] }}/{{ $ringkasanBerkas['wajib_total'] }} Jenis Terunggah
                        </span>
                        <a href="{{ route('pensiunan.berkas.index') }}" class="btn btn-warning btn-login-primary btn-dash-sm px-3" style="min-height: 2.25rem;">
                            <x-icon name="upload" :size="15" />
                            <span>Kelola Berkas</span>
                        </a>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-4">
                        <div class="queue-status-box">
                            <div class="small fw-bold text-navy mb-1">Menunggu</div>
                            <div class="queue-status-count hrd-count-warn">{{ $ringkasanBerkas['menunggu'] }}</div>
                            <div class="text-muted small mt-1">Ditinjau HRD</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="queue-status-box">
                            <div class="small fw-bold text-navy mb-1">Disetujui</div>
                            <div class="queue-status-count hrd-count-success">{{ $ringkasanBerkas['disetujui'] }}</div>
                            <div class="text-muted small mt-1">Berkas valid</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="queue-status-box">
                            <div class="small fw-bold text-navy mb-1">Ditolak</div>
                            <div class="queue-status-count text-danger">{{ $ringkasanBerkas['ditolak'] }}</div>
                            <div class="text-muted small mt-1">Perlu unggah ulang</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Baris 5: Status Pengajuan & Rekap Pencairan Terbaru --}}
            <section class="dash-panel" id="riwayat-penerimaan" aria-label="Status pengajuan dan rekap pencairan">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="history" :size="19" />
                        <span>Status Pengajuan &amp; Rekap Pencairan</span>
                    </h2>
                    <div class="d-flex align-items-center gap-2">
                        <span class="dash-panel-chip">{{ $jumlahHistori }} Pengajuan</span>
                        @if ($jumlahHistori > 0)
                            <a href="{{ route('pensiunan.histori') }}" class="btn btn-outline-primary btn-dash-sm no-print">
                                Lihat Semua
                            </a>
                        @endif
                    </div>
                </div>

                @if ($rekapPencairan->isEmpty())
                    <div class="text-center text-muted py-4">
                        Belum ada data persetujuan pencairan yang tersedia untuk akun Anda.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table dash-table">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th>Tgl Disetujui</th>
                                    <th>Rekening Tujuan</th>
                                    <th>Petugas Keuangan</th>
                                    <th>Status</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rekapPencairan->take(5) as $row)
                                    @php
                                        $statusSlug = str_replace(' ', '-', strtolower($row->status));
                                        $tanggalFmt = PensiunanPortalService::formatTanggal($row->tanggal_disetujui);
                                        $eksporFmt = $row->tanggal_ekspor ? PensiunanPortalService::formatTanggal($row->tanggal_ekspor) : 'Menunggu ekspor ke pusat';
                                        $jumlahFmt = PensiunanPortalService::formatRupiah($row->jumlah);
                                        $petugasLabel = $row->keuangan ? "{$row->keuangan->nama} (#{$row->id_keuangan})" : "#{$row->id_keuangan}";
                                    @endphp
                                    <tr
                                        data-report-row
                                        data-periode="{{ PensiunanPortalService::formatPeriode($row->periode_bulan) }}"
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
                                        <td class="fw-bold text-nowrap">{{ PensiunanPortalService::formatPeriode($row->periode_bulan) }}</td>
                                        <td class="text-nowrap">{{ $tanggalFmt }}</td>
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
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif
    </div>

    @include('pensiunan.partials.receipt-modal', ['pensiunan' => $pensiunan])
@endsection
