@php
    $appName = $appName ?? 'JM RetirePlan';
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', $appName)</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-body">
        <div class="app-shell">
            @yield('sidebar')

            <div class="app-sidebar-backdrop" data-sidebar-close aria-hidden="true"></div>

            <div class="app-workspace">
                <svg class="app-silhouette-top d-none d-lg-block" viewBox="0 0 520 220" fill="none" aria-hidden="true" focusable="false">
                    <path d="M120 0 C 210 55, 310 25, 420 90 C 465 116, 498 118, 520 112 L 520 0 Z" fill="rgba(19, 99, 172, 0.09)" />
                    <path d="M230 0 C 310 42, 395 28, 520 74 L 520 0 Z" fill="rgba(236, 193, 31, 0.11)" />
                    <circle cx="468" cy="36" r="56" stroke="rgba(19, 99, 172, 0.1)" stroke-width="14" />
                </svg>

                <svg class="app-silhouette-bg d-none d-lg-block" viewBox="0 0 460 340" fill="none" aria-hidden="true" focusable="false">
                    <path d="M460 95 C 345 106, 278 188, 228 272 C 204 312, 160 340, 108 340 L 460 340 Z" fill="rgba(19, 99, 172, 0.12)" />
                    <path d="M460 165 C 365 174, 305 236, 266 300 C 250 326, 224 340, 196 340 L 460 340 Z" fill="rgba(236, 193, 31, 0.18)" />
                    <circle cx="395" cy="288" r="84" stroke="rgba(236, 193, 31, 0.34)" stroke-width="20" />
                    <circle cx="395" cy="288" r="46" fill="rgba(19, 99, 172, 0.15)" />
                </svg>

                <div class="app-mobile-bar d-lg-none">
                    <button
                        type="button"
                        class="btn app-sidebar-toggle-btn"
                        data-sidebar-toggle
                        aria-label="Buka atau tutup sidebar"
                        aria-controls="appSidebar"
                        aria-expanded="false"
                    >
                        <x-icon name="panel-left" :size="19" />
                    </button>
                    <div class="d-flex align-items-center gap-2">
                        <x-brand-logo size="kecil" :alt="'Logo ' . $appName" />
                        <span class="fw-bold text-navy">{{ $appName }}</span>
                    </div>
                </div>

                <main class="app-main">
                    <div class="app-desktop-toggle-row d-none d-lg-flex no-print">
                        <button
                            type="button"
                            class="btn app-sidebar-toggle-btn"
                            data-desktop-sidebar-toggle
                            aria-label="Buka atau tutup sidebar"
                            aria-controls="appSidebar"
                            aria-expanded="true"
                            title="Buka / Tutup Sidebar"
                        >
                            <x-icon name="panel-left" :size="19" />
                        </button>
                    </div>

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
