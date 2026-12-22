@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $rekapList ??= $data['rekap_pencairan'];

    $summary ??= [
        'total_diekspor_fmt' => 'Rp 4.970.000.000',
        'total_terhitung_fmt' => 'Rp 9.968.000.000',
        'total_terhitung_short' => 'Rp 9,97 M',
        'total_menunggu_fmt' => 'Rp 4.998.000.000',
        'total_pensiunan' => 20,
        'diekspor_count' => 8,
        'disetujui_count' => 2,
        'belum_diajukan_count' => 10,
        'realisasi_persen' => 50,
    ];

    $donutItems ??= [
        ['key' => 'diekspor', 'label' => 'Diekspor ke Pusat', 'amount_short' => 'Rp 4,97 M', 'percent' => 49.9, 'color' => 'var(--color-success)'],
        ['key' => 'belum', 'label' => 'Belum Disetujui', 'amount_short' => 'Rp 4,30 M', 'percent' => 43.1, 'color' => 'var(--color-ocean-blue)'],
        ['key' => 'disetujui', 'label' => 'Siap Diekspor (Disetujui)', 'amount_short' => 'Rp 700 Jt', 'percent' => 7.0, 'color' => 'var(--color-golden-amber)'],
    ];

    $trendGridLabels ??= ['Rp 5 M', 'Rp 3,7 M', 'Rp 2,5 M', 'Rp 1,2 M', 'Rp 0'];

    $trendPoints ??= [
        ['label' => 'Jul', 'amount' => 1820000000, 'formatted' => 'Rp 1,82 M'],
        ['label' => 'Agu', 'amount' => 2460000000, 'formatted' => 'Rp 2,46 M'],
        ['label' => 'Sep', 'amount' => 3180000000, 'formatted' => 'Rp 3,18 M'],
        ['label' => 'Okt', 'amount' => 4312000000, 'formatted' => 'Rp 4,31 M'],
        ['label' => 'Nov', 'amount' => 4970000000, 'formatted' => 'Rp 4,97 M'],
        ['label' => 'Des', 'amount' => 5670000000, 'formatted' => 'Rp 5,67 M'],
    ];

    $budgetCards ??= [
        ['title' => 'Uang Pesangon (UP)', 'caption' => 'Rp 3,64 M / Rp 6,41 M', 'percent' => 57, 'icon' => 'wallet', 'color' => 'var(--color-ocean-blue)'],
        ['title' => 'UPMK Masa Kerja', 'caption' => 'Rp 2,03 M / Rp 3,56 M', 'percent' => 57, 'icon' => 'calculator', 'color' => 'var(--color-midnight-navy)'],
        ['title' => 'Pensiunan Gol. IV', 'caption' => '4 dari 7 masuk rekap', 'percent' => 57, 'icon' => 'users', 'color' => 'var(--color-success)'],
        ['title' => 'Pensiunan Gol. III', 'caption' => '5 dari 11 masuk rekap', 'percent' => 45, 'icon' => 'users', 'color' => 'var(--color-golden-amber)'],
        ['title' => 'Pensiunan Gol. II', 'caption' => '1 dari 2 masuk rekap', 'percent' => 50, 'icon' => 'clock', 'color' => 'var(--color-ocean-blue)'],
    ];

    $recentApprovals ??= array_slice($rekapList, 0, 5);

    $isAuthKeuangan = auth()->check();
    $perhitunganHref = $isAuthKeuangan && Route::has('keuangan.perhitungan')
        ? route('keuangan.perhitungan')
        : route('preview.keuangan.perhitungan');
    $buatPembayaranHref = $isAuthKeuangan && Route::has('keuangan.pembayaran.create')
        ? route('keuangan.pembayaran.create')
        : route('preview.keuangan.pembayaran.create');
    $pembayaranHref = $isAuthKeuangan && Route::has('keuangan.pembayaran')
        ? route('keuangan.pembayaran')
        : route('preview.keuangan.pembayaran');
    $laporanHref = $isAuthKeuangan && Route::has('keuangan.laporan')
        ? route('keuangan.laporan')
        : route('preview.keuangan.laporan');
    $showRouteName = $isAuthKeuangan && Route::has('keuangan.pembayaran.show')
        ? 'keuangan.pembayaran.show'
        : 'preview.keuangan.pembayaran.show';
@endphp

@extends('layouts.app')

@section('title', 'Dashboard Keuangan - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'dashboard',
        'namaPetugas' => $namaPetugas,
        'pendingBadge' => $summary['disetujui_count'],
    ])
@endsection

@section('content')
    @php
        $circumference = 2 * pi() * 58;
        $donutOffset = 0;

        $chartLeft = 56;
        $chartRight = 504;
        $chartTop = 18;
        $chartBottom = 170;
        $chartWidth = $chartRight - $chartLeft;
        $chartHeight = $chartBottom - $chartTop;

        $amounts = array_column($trendPoints, 'amount');
        $maxAmount = max($amounts ?: [1]);
        $pointCount = max(count($trendPoints), 1);

        $svgPoints = [];
        foreach ($trendPoints as $idx => $pt) {
            $x = $pointCount > 1
                ? $chartLeft + ($idx * ($chartWidth / ($pointCount - 1)))
                : $chartLeft + ($chartWidth / 2);
            $ratio = $maxAmount > 0 ? ($pt['amount'] / $maxAmount) : 0;
            $y = $chartBottom - ($ratio * $chartHeight);
            $svgPoints[] = [
                'x' => round($x, 1),
                'y' => round($y, 1),
                'label' => $pt['label'],
                'formatted' => $pt['formatted'],
            ];
        }

        $linePath = '';
        foreach ($svgPoints as $i => $p) {
            $linePath .= ($i === 0 ? 'M ' : ' L ') . $p['x'] . ' ' . $p['y'];
        }
        $areaPath = $linePath;
        if (count($svgPoints) > 0) {
            $firstPt = $svgPoints[0];
            $lastPt = $svgPoints[count($svgPoints) - 1];
            $areaPath .= " L {$lastPt['x']} {$chartBottom} L {$firstPt['x']} {$chartBottom} Z";
        }
        $latestPoint = $svgPoints[count($svgPoints) - 1] ?? ['label' => '-', 'formatted' => 'Rp 0'];
    @endphp

    {{-- Header Sambutan --}}
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Selamat datang, {{ $namaPetugas }}</h1>
            <p class="dash-subtitle">Ringkasan perhitungan UP/UPMK dan persetujuan Rekap Pencairan cabang untuk Kantor Pusat.</p>
        </div>

        <div class="dash-header-actions">
            <a href="{{ $perhitunganHref }}" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;">
                <x-icon name="calculator" :size="17" />
                <span>Hitung Pensiun</span>
            </a>
            <a href="{{ $buatPembayaranHref }}" class="btn btn-warning btn-login-primary px-3" style="min-height: 2.65rem;">
                <x-icon name="plus-circle" :size="17" />
                <span>Setujui Pencairan</span>
            </a>
        </div>
    </header>

    {{-- 4 Kartu KPI Utama --}}
    <section class="row g-3 mb-4" aria-label="Ringkasan metrik keuangan">
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="kpi-card kpi-card--success">
                <div>
                    <div class="kpi-icon-badge kpi-icon-badge--success">
                        <x-icon name="check-circle" :size="20" />
                    </div>
                    <p class="kpi-label">Diekspor ke Pusat</p>
                    <p class="kpi-value">{{ $summary['total_diekspor_fmt'] }}</p>
                    <p class="kpi-meta kpi-meta--up">↗ {{ $summary['diekspor_count'] }} pensiunan dikirim ke pusat</p>
                </div>
                <svg class="kpi-sparkline" viewBox="0 0 180 34" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M2 28 C 28 24, 42 18, 68 20 C 95 22, 118 11, 142 12 C 156 13, 168 6, 178 4" fill="none" stroke="var(--color-success)" stroke-width="2.4" stroke-linecap="round" />
                </svg>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="kpi-card kpi-card--ocean">
                <div>
                    <div class="kpi-icon-badge kpi-icon-badge--ocean">
                        <x-icon name="calculator" :size="20" />
                    </div>
                    <p class="kpi-label">Total Kewajiban Terhitung</p>
                    <p class="kpi-value">{{ $summary['total_terhitung_fmt'] }}</p>
                    <p class="kpi-meta kpi-meta--warn">{{ $summary['total_pensiunan'] }} pensiunan terhitung</p>
                </div>
                <svg class="kpi-sparkline" viewBox="0 0 180 34" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M2 25 C 32 23, 56 17, 82 18 C 110 19, 134 9, 158 10 C 166 10, 172 7, 178 5" fill="none" stroke="var(--color-ocean-blue)" stroke-width="2.4" stroke-linecap="round" />
                </svg>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="kpi-card kpi-card--amber">
                <div>
                    <div class="kpi-icon-badge kpi-icon-badge--amber">
                        <x-icon name="clock" :size="20" />
                    </div>
                    <p class="kpi-label">Belum &amp; Siap Ekspor</p>
                    <p class="kpi-value">{{ $summary['total_menunggu_fmt'] }}</p>
                    <p class="kpi-meta kpi-meta--warn">{{ $summary['belum_diajukan_count'] }} belum disetujui · {{ $summary['disetujui_count'] }} siap ekspor</p>
                </div>
                <svg class="kpi-sparkline" viewBox="0 0 180 34" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M2 26 C 34 22, 60 25, 88 18 C 118 11, 144 15, 178 7" fill="none" stroke="var(--color-golden-amber)" stroke-width="2.4" stroke-linecap="round" />
                </svg>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="kpi-card kpi-card--navy">
                <div>
                    <div class="kpi-icon-badge kpi-icon-badge--navy">
                        <x-icon name="trend-up" :size="20" />
                    </div>
                    <p class="kpi-label">Cakupan Rekap Pusat</p>
                    <p class="kpi-value">{{ $summary['realisasi_persen'] }}%</p>
                </div>
                <div>
                    <div class="kpi-progress" role="progressbar" aria-valuenow="{{ $summary['realisasi_persen'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase rekap pencairan ke pusat">
                        <div class="kpi-progress-bar" style="width: {{ $summary['realisasi_persen'] }}%;"></div>
                    </div>
                    <p class="kpi-meta kpi-meta--warn mb-0">{{ $summary['diekspor_count'] + $summary['disetujui_count'] }} dari {{ $summary['total_pensiunan'] }} masuk rekap pencairan</p>
                </div>
            </article>
        </div>
    </section>

    {{-- 2 Grafik Utama: Donut Komposisi & Tren Pencatatan --}}
    <section class="row g-3 mb-4" aria-label="Grafik analisis keuangan">
        <div class="col-12 col-xl-6">
            <div class="dash-panel" data-donut-chart>
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="bar-chart" :size="19" />
                        <span>Status &amp; Alokasi Dana Pensiun</span>
                    </h2>
                    <span class="dash-panel-chip">Total {{ $summary['total_pensiunan'] }} Data</span>
                </div>

                <div class="donut-layout">
                    <div class="donut-svg-wrap">
                        <svg class="donut-svg" viewBox="0 0 160 160" role="img" aria-label="Grafik donat alokasi status dana pensiun">
                            <circle cx="80" cy="80" r="58" fill="none" stroke="rgba(30, 46, 123, 0.08)" stroke-width="25" />
                            @foreach ($donutItems as $item)
                                @php
                                    $dashLen = ($item['percent'] / 100) * $circumference;
                                    $dashArray = number_format($dashLen, 2, '.', '') . ' ' . number_format($circumference, 2, '.', '');
                                    $dashOffset = '-' . number_format($donutOffset, 2, '.', '');
                                    $donutOffset += $dashLen;
                                @endphp
                                <circle
                                    class="donut-segment"
                                    cx="80"
                                    cy="80"
                                    r="58"
                                    fill="none"
                                    stroke="{{ $item['color'] }}"
                                    stroke-width="25"
                                    stroke-dasharray="{{ $dashArray }}"
                                    stroke-dashoffset="{{ $dashOffset }}"
                                    data-donut-segment="{{ $item['key'] }}"
                                />
                            @endforeach
                        </svg>

                        <div class="donut-center">
                            <span class="donut-center-value" data-donut-center-value data-default-value="{{ $summary['total_terhitung_short'] }}">
                                {{ $summary['total_terhitung_short'] }}
                            </span>
                            <span class="donut-center-label" data-donut-center-label data-default-label="Total Terhitung">
                                Total Terhitung
                            </span>
                        </div>
                    </div>

                    <div class="donut-legend">
                        @foreach ($donutItems as $item)
                            <div
                                class="donut-legend-item"
                                data-donut-legend="{{ $item['key'] }}"
                                data-value="{{ $item['amount_short'] }}"
                                data-label="{{ $item['label'] }} ({{ $item['percent'] }}%)"
                            >
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="donut-legend-dot" style="background-color: {{ $item['color'] }};"></span>
                                    <span class="fw-semibold text-truncate">{{ $item['label'] }}</span>
                                </div>
                                <div class="text-end text-nowrap">
                                    <span class="fw-bold">{{ $item['amount_short'] }}</span>
                                    <span class="text-muted ms-1">({{ $item['percent'] }}%)</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="dash-highlight-bar">
                    <span class="d-inline-flex align-items-center gap-2">
                        <x-icon name="check-circle" :size="15" />
                        <span>Status Tertinggi: <strong>{{ $donutItems[0]['label'] }}</strong> ({{ $donutItems[0]['percent'] }}%)</span>
                    </span>
                    <span class="text-primary">Arahkan kursor ke grafik</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="dash-panel" data-trend-chart>
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="trend-up" :size="19" />
                        <span>Tren Pencatatan Dana Pensiun</span>
                    </h2>
                    <span class="dash-panel-chip">6 Bulan Terakhir</span>
                </div>

                <div class="trend-chart-wrap">
                    <div class="trend-tooltip" aria-live="polite">
                        <div class="trend-tooltip-value" data-trend-tooltip-value>{{ $latestPoint['formatted'] }}</div>
                        <div data-trend-tooltip-label>{{ $latestPoint['label'] }}</div>
                    </div>

                    <svg class="trend-svg" viewBox="0 0 520 200" role="img" aria-label="Grafik tren pencatatan pembayaran pensiun">
                        <defs>
                            <linearGradient id="trendAreaGradient" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="var(--color-ocean-blue)" stop-opacity="0.28" />
                                <stop offset="100%" stop-color="var(--color-ocean-blue)" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>

                        @foreach ($trendGridLabels as $idx => $gridLabel)
                            @php
                                $gy = $chartTop + ($idx * ($chartHeight / max(count($trendGridLabels) - 1, 1)));
                            @endphp
                            <line class="trend-grid-line" x1="{{ $chartLeft }}" y1="{{ round($gy, 1) }}" x2="{{ $chartRight }}" y2="{{ round($gy, 1) }}" />
                            <text class="trend-axis-label" x="4" y="{{ round($gy + 4, 1) }}">{{ $gridLabel }}</text>
                        @endforeach

                        @if ($areaPath !== '')
                            <path d="{{ $areaPath }}" fill="url(#trendAreaGradient)" />
                            <path class="trend-line-path" d="{{ $linePath }}" />
                        @endif

                        @foreach ($svgPoints as $idx => $pt)
                            <circle
                                class="trend-point {{ $idx === count($svgPoints) - 1 ? 'is-active' : '' }}"
                                cx="{{ $pt['x'] }}"
                                cy="{{ $pt['y'] }}"
                                r="5"
                                tabindex="0"
                                data-trend-point
                                data-value="{{ $pt['formatted'] }}"
                                data-label="{{ $pt['label'] }}"
                                aria-label="{{ $pt['label'] }}: {{ $pt['formatted'] }}"
                            />
                            <text class="trend-axis-label" x="{{ $pt['x'] }}" y="192" text-anchor="middle">{{ $pt['label'] }}</text>
                        @endforeach
                    </svg>
                </div>

                <div class="dash-highlight-bar">
                    <span>Akumulasi pengajuan rekap pencairan ke Pusat meningkat</span>
                    <span class="text-success fw-bold">+14,2% ↗</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Ringkasan Anggaran per Komponen & Golongan --}}
    <section class="dash-panel mb-4" aria-label="Ringkasan alokasi komponen dan golongan">
        <div class="dash-panel-header">
            <h2 class="dash-panel-title">
                <x-icon name="wallet" :size="19" />
                <span>Ringkasan Alokasi &amp; Realisasi per Kategori</span>
            </h2>
            <a href="{{ $laporanHref }}" class="dash-panel-link">Detail Laporan →</a>
        </div>

        <div class="row g-3">
            @foreach ($budgetCards as $card)
                <div class="col-12 col-sm-6 col-lg">
                    <div class="mini-stat-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="mini-stat-icon" style="background-color: {{ $card['color'] }};">
                                <x-icon :name="$card['icon']" :size="17" />
                            </span>
                            <span class="fw-bold small">{{ $card['percent'] }}%</span>
                        </div>
                        <p class="fw-bold mb-1 small">{{ $card['title'] }}</p>
                        <p class="text-muted mb-2" style="font-size: 0.78rem;">{{ $card['caption'] }}</p>
                        <div class="mini-stat-progress">
                            <div class="mini-stat-progress-bar" style="width: {{ $card['percent'] }}%; background-color: {{ $card['color'] }};"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Tabel Rekap Pencairan Terbaru --}}
    <section class="dash-panel mb-4" id="histori-terbaru" aria-label="Rekap pencairan terbaru">
        <div class="dash-panel-header">
            <h2 class="dash-panel-title">
                <x-icon name="history" :size="19" />
                <span>Rekap Pencairan Terbaru</span>
            </h2>
            <a href="{{ $pembayaranHref }}" class="dash-panel-link">Lihat Semua →</a>
        </div>

        <div class="table-responsive">
            <table class="table dash-table">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Tgl Disetujui</th>
                        <th>Pensiunan</th>
                        <th>Rekening Tujuan</th>
                        <th>Status</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentApprovals as $item)
                        @php
                            $statusSlug = str_replace(' ', '-', strtolower($item['status']));
                        @endphp
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $item['periode_bulan'] }}</td>
                            <td class="text-nowrap">{{ $item['tanggal'] }}</td>
                            <td>
                                <div class="fw-bold">{{ $item['nama'] }}</div>
                                <div class="text-muted small">NIP {{ $item['nip'] }} · {{ $item['jabatan'] }}</div>
                            </td>
                            <td>
                                <span class="d-inline-flex align-items-center gap-2">
                                    <x-icon name="bank" :size="16" />
                                    <span>{{ $item['nama_bank'] }}</span>
                                </span>
                            </td>
                            <td>
                                <span class="status-pill status-pill--{{ $statusSlug }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td class="text-end fw-bold text-nowrap">{{ $item['jumlah_fmt'] }}</td>
                            <td class="text-end">
                                <a href="{{ route($showRouteName, $item['id']) }}" class="btn btn-outline-primary btn-dash-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Banner Aksi Bawah --}}
    <section class="dash-bottom-banner" id="pembayaran-segera" aria-label="Aksi cepat persetujuan dan export rekap">
        <div>
            <h2 class="h5 fw-bold mb-1">Siap menyetujui &amp; mengekspor rekap pencairan bulan ini?</h2>
            <p class="mb-0 opacity-75 small">
                Terdapat {{ $summary['belum_diajukan_count'] }} hasil perhitungan pensiun belum diajukan dan {{ $summary['disetujui_count'] }} data berstatus Disetujui siap diekspor ke Kantor Pusat.
            </p>
        </div>
        <a href="{{ $laporanHref }}" class="btn btn-warning dash-bottom-banner-btn">
            Buka Export Rekap Pusat →
        </a>
    </section>
@endsection
