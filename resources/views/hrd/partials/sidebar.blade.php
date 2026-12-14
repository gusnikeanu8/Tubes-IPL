@php
    $previewData = require resource_path('views/hrd/partials/preview_data.php');
    $verifikasiMenunggu = $jumlahVerifikasiMenunggu ?? $previewData['jumlah_verifikasi_menunggu'];
    $notifikasiBelumDibaca = $jumlahNotifikasiBelumDibaca ?? $previewData['jumlah_notifikasi_belum_dibaca'];

    $dashboardHref = auth()->check() && Route::has('dashboard.hrd')
        ? route('dashboard.hrd')
        : route('preview.hrd.dashboard');

    $rekeningHref = Route::has('preview.hrd.rekening.index')
        ? route('preview.hrd.rekening.index')
        : url('/preview/hrd/rekening');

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
                    'href' => route('preview.hrd.pensiunan.index'),
                ],
                [
                    'key' => 'rekening',
                    'label' => 'Rekening Pensiunan',
                    'icon' => 'credit-card',
                    'href' => $rekeningHref,
                ],
                [
                    'key' => 'verifikasi',
                    'label' => 'Verifikasi Data',
                    'icon' => 'file-text',
                    'href' => $verifikasiHref,
                    'badge' => $verifikasiMenunggu > 0 ? (string) $verifikasiMenunggu : null,
                ],
                [
                    'key' => 'notifikasi',
                    'label' => 'Pusat Notifikasi',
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
