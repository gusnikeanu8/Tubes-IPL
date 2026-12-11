@php
    $userName = $namaPensiunan ?? (auth()->user()->nama ?? 'Pensiunan');
    $badgeHistori = isset($jumlahHistori) && $jumlahHistori > 0 ? (string) $jumlahHistori : null;

    $pensiunanMenu = [
        [
            'key' => 'dashboard',
            'label' => 'Ringkasan Pensiun',
            'icon' => 'grid',
            'href' => route('dashboard.pensiunan'),
        ],
        [
            'key' => 'perhitungan',
            'label' => 'Rincian UP & UPMK',
            'icon' => 'calculator',
            'href' => route('pensiunan.perhitungan'),
        ],
        [
            'key' => 'histori',
            'label' => 'Histori Pembayaran',
            'icon' => 'history',
            'href' => route('pensiunan.histori'),
            'badge' => $badgeHistori,
        ],
        [
            'key' => 'profil',
            'label' => 'Profil & Rekening',
            'icon' => 'user',
            'href' => route('pensiunan.profil'),
        ],
    ];
@endphp

<x-app-sidebar
    app-name="JM RetirePlan"
    company-name="PT Jasa Marga (Persero) Tbk"
    role-label="Pensiunan"
    :user-name="$userName"
    :active-menu="$activeMenu ?? 'dashboard'"
    :menu-items="$pensiunanMenu"
    :show-promo="$showPromo ?? true"
    cta-title="Bukti Pembayaran"
    cta-text="Pantau status pencatatan pembayaran dan cetak slip histori dana pensiun Anda."
    cta-label="Lihat Histori"
    :cta-href="route('pensiunan.histori')"
/>
