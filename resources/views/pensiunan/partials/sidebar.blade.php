@php
    $userName = $namaPensiunan ?? (auth()->user()->nama ?? 'Pensiunan');
    $badgeHistori = isset($jumlahHistori) && $jumlahHistori > 0
        ? (string) $jumlahHistori
        : null;
    $badgeBerkas = isset($jumlahBerkasMenunggu) && $jumlahBerkasMenunggu > 0
        ? (string) $jumlahBerkasMenunggu
        : null;

    $dashboardHref = auth()->check() && Route::has('dashboard.pensiunan')
        ? route('dashboard.pensiunan')
        : route('preview.pensiunan.dashboard');

    $pensiunanMenu = [
        [
            'key' => 'dashboard',
            'label' => 'Ringkasan Pensiun',
            'icon' => 'grid',
            'href' => $dashboardHref,
        ],
        [
            'key' => 'perhitungan',
            'label' => 'Rincian UP & UPMK',
            'icon' => 'calculator',
            'href' => Route::has('pensiunan.perhitungan')
                ? route('pensiunan.perhitungan')
                : $dashboardHref . '#rincian-hak',
        ],
        [
            'key' => 'histori',
            'label' => 'Status Pencairan',
            'icon' => 'history',
            'href' => Route::has('pensiunan.histori')
                ? route('pensiunan.histori')
                : $dashboardHref . '#riwayat-penerimaan',
            'badge' => $badgeHistori,
        ],
        [
            'key' => 'berkas',
            'label' => 'Pemberkasan',
            'icon' => 'file-text',
            'href' => Route::has('pensiunan.berkas.index')
                ? route('pensiunan.berkas.index')
                : $dashboardHref . '#status-pemberkasan',
            'badge' => $badgeBerkas,
        ],
        [
            'key' => 'profil',
            'label' => 'Profil & Rekening',
            'icon' => 'user',
            'href' => Route::has('pensiunan.profil')
                ? route('pensiunan.profil')
                : $dashboardHref . '#profil-rekening',
        ],
    ];

    if (isset($menuItems)) {
        $pensiunanMenu = $menuItems;
    }
@endphp

<x-app-sidebar
    app-name="JM RetirePlan"
    company-name="PT Jasa Marga (Persero) Tbk"
    role-label="Pensiunan"
    :user-name="$userName"
    :active-menu="$activeMenu ?? 'dashboard'"
    :menu-items="$pensiunanMenu"
    :show-promo="$showPromo ?? true"
    cta-title="Progres Pencairan"
    cta-text="Pantau persetujuan pencairan cabang dan pengiriman rekap ke Kantor Pusat."
    cta-label="Lihat Status"
    :cta-href="Route::has('pensiunan.histori')
        ? route('pensiunan.histori')
        : $dashboardHref . '#riwayat-penerimaan'"
/>
