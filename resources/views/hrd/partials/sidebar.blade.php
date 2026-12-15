@php
    $isPreview = request()->routeIs('preview.hrd.*');
    $previewData = $isPreview ? require resource_path('views/hrd/partials/preview_data.php') : [];
    $verifikasiMenunggu = $jumlahVerifikasiMenunggu ?? $previewData['jumlah_verifikasi_menunggu'] ?? 0;
    $notifikasiBelumDibaca = $jumlahNotifikasiBelumDibaca ?? $previewData['jumlah_notifikasi_belum_dibaca'] ?? 0;

    $dashboardHref = auth()->check() && Route::has('dashboard.hrd')
        ? route('dashboard.hrd')
        : route('preview.hrd.dashboard');

    $pensiunanHref = $isPreview ? route('preview.hrd.pensiunan.index') : route('hrd.pensiunan.index');
    $rekeningHref = $isPreview ? route('preview.hrd.rekening.index') : route('hrd.rekening.index');

    $verifikasiHref = Route::has('preview.hrd.verifikasi.index')
        ? route('preview.hrd.verifikasi.index')
        : url('/preview/hrd/verifikasi');

    $notifikasiHref = Route::has('preview.hrd.notifikasi.index')
        ? route('preview.hrd.notifikasi.index')
        : url('/preview/hrd/notifikasi');

    $hrdGroups = $menuGroups ?? [
        [
            'heading' => 'MENU UTAMA',
            'items' => [
                [
                    'key' => 'dashboard',
                    'label' => 'Dashboard',
                    'icon' => 'grid',
                    'href' => $dashboardHref,
                ],
                [
                    'key' => 'pensiunan',
                    'label' => 'Data Pensiunan',
                    'icon' => 'users',
                    'href' => $pensiunanHref,
                ],
                [
                    'key' => 'rekening',
                    'label' => 'Rekening Pensiunan',
                    'icon' => 'credit-card',
                    'href' => $rekeningHref,
                ],
                [
                    'key' => 'verifikasi',
                    'label' => $isPreview ? 'Verifikasi Data' : 'Verifikasi Data (Pratinjau)',
                    'icon' => 'file-text',
                    'href' => $verifikasiHref,
                    'badge' => $verifikasiMenunggu > 0 ? (string) $verifikasiMenunggu : null,
                ],
                [
                    'key' => 'notifikasi',
                    'label' => $isPreview ? 'Pusat Notifikasi' : 'Pusat Notifikasi (Pratinjau)',
                    'icon' => 'bell',
                    'href' => $notifikasiHref,
                    'badge' => $notifikasiBelumDibaca > 0 ? (string) $notifikasiBelumDibaca : null,
                ],
            ],
        ],
    ];
@endphp

<x-app-sidebar
    app-name="JM RetirePlan"
    company-name="PT Jasa Marga (Persero) Tbk"
    role-label="HRD"
    :user-name="$namaHrd ?? (auth()->user()->nama ?? 'Bunga Cempaka')"
    :active-menu="$activeMenu ?? 'dashboard'"
    :menu-groups="$hrdGroups"
/>
