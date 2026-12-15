@php
    $isAuthenticatedKeuangan = auth()->check();

    $dashboardHref = $isAuthenticatedKeuangan && Route::has('dashboard.keuangan')
        ? route('dashboard.keuangan')
        : route('preview.keuangan.dashboard');

    $perhitunganHref = $isAuthenticatedKeuangan && Route::has('keuangan.perhitungan')
        ? route('keuangan.perhitungan')
        : route('preview.keuangan.perhitungan');

    $buatPembayaranHref = $isAuthenticatedKeuangan && Route::has('keuangan.pembayaran.create')
        ? route('keuangan.pembayaran.create')
        : route('preview.keuangan.pembayaran.create');

    $keuanganGroups = $menuGroups ?? [
        [
            'heading' => 'MENU UTAMA',
            'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid', 'href' => $dashboardHref],
            ],
        ],
        [
            'heading' => 'PERHITUNGAN & PEMBAYARAN',
            'items' => [
                ['key' => 'perhitungan', 'label' => 'Perhitungan Pensiun', 'icon' => 'calculator', 'href' => $perhitunganHref],
                ['key' => 'pembayaran', 'label' => 'Histori Pembayaran', 'icon' => 'wallet', 'href' => route('preview.keuangan.pembayaran'), 'badge' => (string) ($pendingBadge ?? 2)],
                ['key' => 'buat-pembayaran', 'label' => 'Catat Pembayaran', 'icon' => 'plus-circle', 'href' => $buatPembayaranHref],
                ['key' => 'rekening', 'label' => 'Data Pensiunan & Gaji', 'icon' => 'users', 'href' => route('preview.keuangan.rekening')],
            ],
        ],
        [
            'heading' => 'LAPORAN',
            'items' => [
                ['key' => 'laporan', 'label' => 'Laporan Pembayaran', 'icon' => 'bar-chart', 'href' => route('preview.keuangan.laporan')],
            ],
        ],
    ];
@endphp

<x-app-sidebar
    app-name="JM RetirePlan"
    company-name="PT Jasa Marga (Persero) Tbk"
    role-label="Divisi Keuangan"
    :user-name="$namaPetugas ?? (auth()->user()->nama ?? 'Dinda Anggraini')"
    :active-menu="$activeMenu ?? 'dashboard'"
    :menu-groups="$keuanganGroups"
/>
