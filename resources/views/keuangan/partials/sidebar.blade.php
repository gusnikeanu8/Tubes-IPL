@php
    $dashboardHref = auth()->check() && Route::has('dashboard.keuangan')
        ? route('dashboard.keuangan')
        : route('preview.keuangan.dashboard');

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
                ['key' => 'perhitungan', 'label' => 'Perhitungan Pensiun', 'icon' => 'calculator', 'href' => route('preview.keuangan.perhitungan')],
                ['key' => 'pembayaran', 'label' => 'Rekap Pencairan', 'icon' => 'wallet', 'href' => route('preview.keuangan.pembayaran'), 'badge' => (string) ($pendingBadge ?? 2)],
                ['key' => 'buat-pembayaran', 'label' => 'Setujui Pencairan', 'icon' => 'plus-circle', 'href' => route('preview.keuangan.pembayaran.create')],
                ['key' => 'rekening', 'label' => 'Data Pensiunan & Gaji', 'icon' => 'users', 'href' => route('preview.keuangan.rekening')],
            ],
        ],
        [
            'heading' => 'LAPORAN & EXPORT PUSAT',
            'items' => [
                ['key' => 'laporan', 'label' => 'Export Rekap Pusat', 'icon' => 'bar-chart', 'href' => route('preview.keuangan.laporan')],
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
