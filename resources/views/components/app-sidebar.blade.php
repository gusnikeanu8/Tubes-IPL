@props([
    'appName' => 'Sistem Pembayaran Pensiunan',
    'companyName' => 'PT Jasa Marga (Persero) Tbk',
    'roleLabel' => 'Divisi Keuangan',
    'userName' => 'Admin Keuangan',
    'activeMenu' => 'dashboard',
    'menuItems' => [],
    'menuGroups' => [],
    'showPromo' => false,
    'ctaTitle' => 'Kelola Dana Pensiun',
    'ctaText' => 'Proses perhitungan UP/UPMK dan verifikasi pencairan tepat waktu.',
    'ctaLabel' => 'Proses Pembayaran',
    'ctaHref' => '#',
])

@php
    $groupsToRender = !empty($menuGroups)
        ? $menuGroups
        : (!empty($menuItems) ? [['heading' => 'MENU UTAMA', 'items' => $menuItems]] : []);
@endphp

<aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
    <svg class="sidebar-wave-silhouette" viewBox="0 0 280 210" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <path class="sidebar-wave-back" d="M0 68 C 72 42, 134 114, 212 128 C 248 135, 268 156, 280 210 L 0 210 Z" />
        <path class="sidebar-wave-front" d="M0 112 C 76 92, 138 150, 216 160 C 248 164, 268 178, 280 210 L 0 210 Z" />
    </svg>

    <div class="app-sidebar-top">
        <div class="app-sidebar-brand">
            <x-brand-logo size="kecil" :alt="'Logo ' . $appName" />
            <div class="min-w-0">
                <div class="app-sidebar-title">{{ $appName }}</div>
                <div class="app-sidebar-role text-truncate">{{ $companyName }}</div>
            </div>
        </div>

        <nav class="app-sidebar-nav" aria-label="Menu aplikasi">
            @foreach ($groupsToRender as $group)
                @if (!empty($group['heading']))
                    <div class="app-nav-heading">{{ $group['heading'] }}</div>
                @endif

                @foreach ($group['items'] ?? [] as $item)
                    @php
                        $isActive = ($item['key'] ?? '') === $activeMenu;
                    @endphp
                    <a
                        href="{{ $item['href'] ?? '#' }}"
                        class="app-nav-link {{ $isActive ? 'is-active' : '' }}"
                        @if ($isActive) aria-current="page" @endif
                    >
                        <x-icon :name="$item['icon'] ?? 'grid'" :size="18" />
                        <span>{{ $item['label'] }}</span>
                        @if (isset($item['badge']) && $item['badge'] !== '' && $item['badge'] !== null)
                            <span class="app-nav-badge ms-auto flex-shrink-0">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </nav>
    </div>

    <div class="app-sidebar-bottom">
        @if ($showPromo)
            <div class="app-sidebar-promo">
                <div class="app-sidebar-promo-icon">
                    <x-icon name="wallet" :size="22" />
                </div>
                <p class="app-sidebar-promo-title mb-1">{{ $ctaTitle }}</p>
                <p class="app-sidebar-promo-text mb-3">{{ $ctaText }}</p>
                <a href="{{ $ctaHref }}" class="btn btn-warning app-sidebar-cta w-100">
                    <x-icon name="plus" :size="16" />
                    <span>{{ $ctaLabel }}</span>
                </a>
            </div>
        @endif

        <div class="app-sidebar-footer">
            <div class="app-sidebar-user">
                <span class="app-sidebar-avatar">
                    <x-icon name="user" :size="17" />
                </span>
                <div class="min-w-0">
                    <div class="app-sidebar-user-name text-truncate">{{ $userName }}</div>
                    <div class="app-sidebar-user-role text-truncate">{{ $roleLabel }}</div>
                </div>
            </div>

            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="app-sidebar-logout" title="Keluar Sistem" aria-label="Keluar dari akun">
                        <x-icon name="logout" :size="18" />
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="app-sidebar-logout" title="Kembali ke Login" aria-label="Kembali ke Login">
                    <x-icon name="logout" :size="18" />
                </a>
            @endif
        </div>
    </div>
</aside>
