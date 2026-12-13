@php
    $dashboardHref = auth()->check() && Route::has('dashboard.pensiunan')
        ? route('dashboard.pensiunan')
        : route('preview.pensiunan.dashboard');

    $pensiunanMenu = $menuItems ?? [
        ['key' => 'dashboard', 'label' => 'Ringkasan Pensiun', 'icon' => 'grid', 'href' => $dashboardHref],
        ['key' => 'rincian', 'label' => 'Rincian UP & UPMK', 'icon' => 'calculator', 'href' => $dashboardHref . '#rincian-hak'],
        ['key' => 'profil', 'label' => 'Profil & Rekening', 'icon' => 'user', 'href' => $dashboardHref . '#profil-rekening'],
        ['key' => 'riwayat', 'label' => 'Riwayat Penerimaan', 'icon' => 'history', 'href' => $dashboardHref . '#riwayat-penerimaan'],
    ];
@endphp

<x-app-sidebar
    app-name="JM RetirePlan"
    company-name="PT Jasa Marga (Persero) Tbk"
    role-label="Pensiunan"
    :user-name="$namaPensiunan ?? (auth()->user()->nama ?? 'Bambang Wijaya')"
    :active-menu="$activeMenu ?? 'dashboard'"
    :menu-items="$pensiunanMenu"
    cta-title="Slip Pencairan Dana"
    cta-text="Lihat rincian transfer dan cetak bukti penerimaan dana pensiun Anda."
    cta-label="Lihat Riwayat Dana"
    :cta-href="$dashboardHref . '#riwayat-penerimaan'"
/>
