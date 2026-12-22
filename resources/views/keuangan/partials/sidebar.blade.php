@php
    $isAuthenticatedKeuangan = auth()->check();

    $dashboardHref = $isAuthenticatedKeuangan && Route::has('dashboard.keuangan')
        ? route('dashboard.keuangan')
        : route('preview.keuangan.dashboard');

    $perhitunganHref = $isAuthenticatedKeuangan && Route::has('keuangan.perhitungan')
        ? route('keuangan.perhitungan')
        : route('preview.keuangan.perhitungan');

    $pembayaranHref = $isAuthenticatedKeuangan && Route::has('keuangan.pembayaran')
        ? route('keuangan.pembayaran')
        : route('preview.keuangan.pembayaran');

    $buatPembayaranHref = $isAuthenticatedKeuangan && Route::has('keuangan.pembayaran.create')
        ? route('keuangan.pembayaran.create')
        : route('preview.keuangan.pembayaran.create');

    $rekeningHref = $isAuthenticatedKeuangan && Route::has('keuangan.rekening')
        ? route('keuangan.rekening')
        : route('preview.keuangan.rekening');

    $laporanHref = $isAuthenticatedKeuangan && Route::has('keuangan.laporan')
        ? route('keuangan.laporan')
        : route('preview.keuangan.laporan');

    $keuanganGroups = $menuGroups ?? [
        [
            'heading' => 'MENU UTAMA',
            'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid', 'href' => $dashboardHref],
            ],
        ],
        [
            'heading' => 'PERHITUNGAN & PENCAIRAN',
            'items' => [
                ['key' => 'perhitungan', 'label' => 'Perhitungan Pensiun', 'icon' => 'calculator', 'href' => $perhitunganHref],
                ['key' => 'pembayaran', 'label' => 'Rekap Pencairan', 'icon' => 'wallet', 'href' => $pembayaranHref, 'badge' => (string) ($pendingBadge ?? 2)],
                ['key' => 'buat-pembayaran', 'label' => 'Setujui Pencairan', 'icon' => 'plus-circle', 'href' => $buatPembayaranHref],
                ['key' => 'rekening', 'label' => 'Data Pensiunan & Gaji', 'icon' => 'users', 'href' => $rekeningHref],
            ],
        ],
        [
            'heading' => 'LAPORAN & EXPORT PUSAT',
            'items' => [
                ['key' => 'laporan', 'label' => 'Export Rekap Pusat', 'icon' => 'bar-chart', 'href' => $laporanHref],
            ],
        ],
    ];
@endphp

<x-app-sidebar
    app-name="JM RetirePlan"
    company-name="PT Jasa Marga (Persero) Tbk"
    role-label="Divisi Keuangan Cabang"
    :user-name="$namaPetugas ?? (auth()->user()->nama ?? 'Dinda Anggraini')"
    :active-menu="$activeMenu ?? 'dashboard'"
    :menu-groups="$keuanganGroups"
/>
