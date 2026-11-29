@props([
    'brandName',
    'note' => 'Masuk untuk melanjutkan akses ke akun Anda',
])

<header class="guest-header d-flex align-items-center">
    <div class="container-fluid px-3 px-sm-4 px-lg-5 d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <x-brand-logo size="kecil" :alt="'Logo ' . $brandName" />
            <span class="guest-header-brand fw-bold">{{ $brandName }}</span>
        </div>

        <p class="guest-header-note d-none d-md-flex align-items-center mb-0">
            {{ $note }}
        </p>
    </div>
</header>
