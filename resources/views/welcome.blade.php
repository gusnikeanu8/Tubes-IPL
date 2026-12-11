@php
    $appName = 'JM RetirePlan';
    $heroPhotoPath = collect(['images/hero-pensiunan.jpg', 'images/hero-pensiunan.png'])
        ->first(fn (string $path) => is_file(public_path($path)));
    $statusActionHref = auth()->check()
        ? (auth()->user()->role === 'pensiunan' ? route('pensiunan.histori') : route('dashboard'))
        : route('login');
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Pembayaran Pensiunan Jasa Marga - {{ $appName }}</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="landing-body">
        {{-- Top Navigation Bar --}}
        <header class="landing-navbar d-flex align-items-center">
            <nav class="navbar navbar-expand-lg w-100 py-2" aria-label="Navigasi utama">
                <div class="container">
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('home') }}" class="landing-brand">
                            <x-brand-logo size="kecil" alt="Logo Dana Pensiun Jasa Marga" />
                            <div>
                                <div class="landing-brand-title">DANA PENSIUN<br>JASA MARGA</div>
                                <div class="landing-brand-sub">Sistem Pembayaran Pensiunan</div>
                            </div>
                        </a>

                        <div class="landing-brand-divider d-none d-xl-block" aria-hidden="true"></div>

                        <div class="landing-brand-org d-none d-xl-block">
                            PT Jasa Marga<br>(Persero) Tbk
                        </div>
                    </div>

                    <button
                        class="navbar-toggler border-0 shadow-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#landingNavbarMenu"
                        aria-controls="landingNavbarMenu"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi"
                    >
                        <x-icon name="menu" :size="24" />
                    </button>

                    <div class="collapse navbar-collapse justify-content-end gap-4" id="landingNavbarMenu">
                        <ul class="navbar-nav landing-nav-links my-3 my-lg-0">
                            <li class="nav-item">
                                <a class="landing-nav-link is-active" href="#beranda">Beranda</a>
                            </li>
                            <li class="nav-item">
                                <a class="landing-nav-link" href="#tentang-kami">Tentang Kami</a>
                            </li>
                            <li class="nav-item">
                                <a class="landing-nav-link" href="#layanan-pensiun">Layanan Pensiun</a>
                            </li>
                            <li class="nav-item">
                                <a class="landing-nav-link" href="#panduan-layanan">Panduan &amp; Unduhan</a>
                            </li>
                            <li class="nav-item">
                                <a class="landing-nav-link" href="#hubungi-kami">Hubungi Kami</a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn-landing-login">
                                    <span>Dashboard Saya</span>
                                    <x-icon name="arrow-right" :size="17" />
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-landing-login">
                                    <span>Masuk / Login</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <main>
            {{-- Hero Section --}}
            <section class="landing-hero" id="beranda">
                <div class="landing-hero-bg-wedge" aria-hidden="true"></div>

                <svg
                    class="landing-hero-gold-arc d-none d-lg-block"
                    viewBox="0 0 300 720"
                    fill="none"
                    preserveAspectRatio="none"
                    aria-hidden="true"
                    focusable="false"
                >
                    <path
                        d="M270 -10 C 175 180, 120 420, 35 730"
                        stroke="#ECC11F"
                        stroke-width="3.5"
                        stroke-linecap="round"
                    />
                    <path
                        d="M295 140 C 210 340, 165 520, 110 730"
                        stroke="rgba(236, 193, 31, 0.38)"
                        stroke-width="2"
                    />
                </svg>

                <div class="container position-relative" style="z-index: 2;">
                    <div class="row align-items-end g-4 g-lg-5">
                        {{-- Kolom Kiri: Copywriting & CTA --}}
                        <div class="col-12 col-lg-6 align-self-center pb-3 pb-lg-5">
                            <div class="mb-3">
                                <span class="landing-hero-badge">
                                    Layanan Digital Purnakarya Jasa Marga
                                </span>
                            </div>

                            <h1 class="landing-hero-title mb-3">
                                Sistem Pembayaran Pensiunan Jasa Marga
                            </h1>

                            <p class="landing-hero-subtitle mb-4">
                                Kemudahan, Transparansi, dan Keamanan Pencairan Dana Pensiun di Masa Purna Bakti. Tepat Waktu, Akuntabel, dan Terpercaya.
                            </p>

                            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                                <a href="{{ $statusActionHref }}" class="btn-landing-primary">
                                    <span>Cek Status Pembayaran</span>
                                </a>

                                <a href="#panduan-layanan" class="btn-landing-outline">
                                    <span>Panduan Layanan</span>
                                </a>
                            </div>

                            <ul class="landing-trust-list" aria-label="Keunggulan layanan">
                                <li class="landing-trust-item">
                                    <span class="landing-trust-dot" aria-hidden="true">✓</span>
                                    <span>Akses Akun Terverifikasi</span>
                                </li>
                                <li class="landing-trust-item">
                                    <span class="landing-trust-dot" aria-hidden="true">✓</span>
                                    <span>Perhitungan UP &amp; UPMK Akurat</span>
                                </li>
                                <li class="landing-trust-item">
                                    <span class="landing-trust-dot" aria-hidden="true">✓</span>
                                    <span>Layanan Online 24/7</span>
                                </li>
                            </ul>
                        </div>

                        {{-- Kolom Kanan: Pasangan Pensiunan + Kartu Status Mengambang --}}
                        <div class="col-12 col-lg-6">
                            <div class="landing-visual-stage">
                                {{-- Kartu Status & Lencana Keamanan di Sisi Kanan --}}
                                <div class="landing-right-widgets">
                                    <div class="landing-float-status">
                                        <div class="landing-float-status-icon" aria-hidden="true">
                                            <x-icon name="check-circle" :size="20" />
                                        </div>
                                        <div class="fw-bold text-navy small mb-1">Pembayaran Sukses</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">Manfaat Pensiun UP &amp; UPMK</div>
                                        <div class="fw-extrabold text-navy mt-1" style="font-size: 0.88rem;">Terverifikasi &amp; Terarsip</div>
                                    </div>

                                    <div class="landing-right-badges" aria-hidden="true">
                                        <div class="landing-float-badge">
                                            <x-icon name="shield-check" :size="28" />
                                        </div>
                                        <div class="landing-float-badge landing-float-badge--navy">
                                            <x-icon name="bank" :size="28" />
                                        </div>
                                    </div>
                                </div>

                                @if ($heroPhotoPath)
                                    <div class="landing-couple-cutout-wrap">
                                        <img
                                            src="{{ asset($heroPhotoPath) }}"
                                            alt="Pasangan pensiunan PT Jasa Marga melihat rincian pembayaran pensiun di ponsel"
                                            class="landing-couple-cutout"
                                        >
                                    </div>
                                @else
                                    <div class="landing-hero-frame">
                                        <svg
                                            viewBox="0 0 640 500"
                                            class="w-100 d-block"
                                            role="img"
                                            aria-label="Ilustrasi portal pembayaran pensiunan Jasa Marga"
                                        >
                                            <defs>
                                                <linearGradient id="skyGrad" x1="0" y1="0" x2="0" y2="1">
                                                    <stop offset="0%" stop-color="#dbeafe" />
                                                    <stop offset="100%" stop-color="#f8fafc" />
                                                </linearGradient>
                                            </defs>
                                            <rect width="640" height="500" fill="url(#skyGrad)" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Tentang Kami --}}
            <section class="landing-section" id="tentang-kami">
                <div class="container">
                    <div class="row justify-content-between align-items-end mb-4 g-3">
                        <div class="col-lg-7">
                            <span class="landing-section-eyebrow">Tentang Kami</span>
                            <h2 class="landing-section-title mb-2">Terintegrasi untuk Pengelolaan Dana Pensiun Jasa Marga</h2>
                            <p class="text-muted mb-0">
                                Sistem Informasi Pembayaran Pensiunan memusatkan pengelolaan data kepesertaan, perhitungan hak dana pensiun, hingga pencatatan histori pembayaran secara transparan dan dapat ditelusuri.
                            </p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <article class="landing-card">
                                <div class="landing-card-icon">
                                    <x-icon name="users" :size="22" />
                                </div>
                                <h3 class="h5 fw-bold text-navy mb-2">HRD</h3>
                                <p class="small text-muted mb-0">
                                    Mengelola data pensiunan, masa kerja dari tanggal masuk hingga tanggal pensiun, status kepesertaan, dan informasi rekening bank penerima.
                                </p>
                            </article>
                        </div>

                        <div class="col-12 col-md-4">
                            <article class="landing-card">
                                <div class="landing-card-icon landing-card-icon--amber">
                                    <x-icon name="calculator" :size="22" />
                                </div>
                                <h3 class="h5 fw-bold text-navy mb-2">Divisi Keuangan</h3>
                                <p class="small text-muted mb-0">
                                    Menghitung nominal UP dan UPMK berdasarkan gaji pensiun dan aturan perhitungan yang berlaku, serta mencatat histori pembayaran resmi.
                                </p>
                            </article>
                        </div>

                        <div class="col-12 col-md-4">
                            <article class="landing-card">
                                <div class="landing-card-icon">
                                    <x-icon name="shield-check" :size="22" />
                                </div>
                                <h3 class="h5 fw-bold text-navy mb-2">Pensiunan</h3>
                                <p class="small text-muted mb-0">
                                    Memantau rincian perhitungan hak pensiun, profil rekening terdaftar, serta histori dan slip pembayaran miliknya sendiri dengan aman.
                                </p>
                            </article>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Layanan Pensiun --}}
            <section class="landing-section landing-section--tinted" id="layanan-pensiun">
                <div class="container">
                    <div class="text-center mx-auto mb-4" style="max-width: 42rem;">
                        <span class="landing-section-eyebrow">Layanan Pensiun</span>
                        <h2 class="landing-section-title mb-2">Fitur Utama Portal Purnakarya</h2>
                        <p class="text-muted mb-0">
                            Dirancang agar setiap pensiunan dapat meninjau rincian hak dan riwayat pencatatan pembayaran dengan cepat dan jelas.
                        </p>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <article class="landing-card">
                                <div class="landing-card-icon">
                                    <x-icon name="wallet" :size="22" />
                                </div>
                                <h3 class="h6 fw-bold text-navy mb-2">Ringkasan Hak Dana</h3>
                                <p class="small text-muted mb-0">
                                    Menampilkan total hak pensiun, proporsi UP &amp; UPMK, serta progres tahapan pencatatan dana.
                                </p>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <article class="landing-card">
                                <div class="landing-card-icon landing-card-icon--amber">
                                    <x-icon name="calculator" :size="22" />
                                </div>
                                <h3 class="h6 fw-bold text-navy mb-2">Transparansi UP &amp; UPMK</h3>
                                <p class="small text-muted mb-0">
                                    Menampilkan komponen gaji pokok, tunjangan, pembulatan masa kerja, serta aturan pengali yang diterapkan.
                                </p>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <article class="landing-card">
                                <div class="landing-card-icon">
                                    <x-icon name="history" :size="22" />
                                </div>
                                <h3 class="h6 fw-bold text-navy mb-2">Histori &amp; Slip Pembayaran</h3>
                                <p class="small text-muted mb-0">
                                    Lacak transaksi berstatus Berhasil, Diproses, atau Gagal lengkap dengan nomor referensi dan cetak slip.
                                </p>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <article class="landing-card">
                                <div class="landing-card-icon landing-card-icon--amber">
                                    <x-icon name="credit-card" :size="22" />
                                </div>
                                <h3 class="h6 fw-bold text-navy mb-2">Profil &amp; Rekening Bank</h3>
                                <p class="small text-muted mb-0">
                                    Memastikan data kepegawaian, golongan, dan rekening bank penerima tercatat sesuai arsip HRD.
                                </p>
                            </article>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Panduan & Unduhan --}}
            <section class="landing-section" id="panduan-layanan">
                <div class="container">
                    <div class="row align-items-center g-4">
                        <div class="col-12 col-lg-5">
                            <span class="landing-section-eyebrow">Panduan &amp; Unduhan</span>
                            <h2 class="landing-section-title mb-3">Langkah Mudah Memantau Pembayaran Pensiun</h2>
                            <p class="text-muted mb-4">
                                Akses data dibatasi secara ketat berdasarkan akun masing-masing. Pastikan Anda menggunakan email resmi yang terdaftar oleh bagian HRD.
                            </p>

                            <a href="{{ $statusActionHref }}" class="btn-landing-primary">
                                <span>{{ auth()->check() ? 'Buka Portal Saya' : 'Masuk Sekarang' }}</span>
                                <x-icon name="arrow-right" :size="18" />
                            </a>
                        </div>

                        <div class="col-12 col-lg-7">
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <div class="landing-card">
                                        <span class="landing-step-num">1</span>
                                        <h3 class="h6 fw-bold text-navy mb-2">Login Akun</h3>
                                        <p class="small text-muted mb-0">
                                            Masuk menggunakan email dan password yang terdaftar untuk diarahkan ke dashboard sesuai peran Anda.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="landing-card">
                                        <span class="landing-step-num">2</span>
                                        <h3 class="h6 fw-bold text-navy mb-2">Cek Rincian</h3>
                                        <p class="small text-muted mb-0">
                                            Tinjau hasil pembulatan masa kerja (0–5 bln ke bawah, 6–11 bln ke atas) serta nominal UP dan UPMK.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="landing-card">
                                        <span class="landing-step-num">3</span>
                                        <h3 class="h6 fw-bold text-navy mb-2">Pantau &amp; Cetak</h3>
                                        <p class="small text-muted mb-0">
                                            Periksa histori pembayaran pribadi berdasarkan nomor referensi dan cetak slip arsip bila diperlukan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- Hubungi Kami & Footer --}}
        <footer class="landing-footer" id="hubungi-kami">
            <div class="container">
                <div class="row g-4 align-items-center justify-content-between">
                    <div class="col-12 col-lg-7">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <x-brand-logo size="kecil" alt="Logo JM RetirePlan" />
                            <div>
                                <div class="fw-bold text-white">{{ $appName }} — Dana Pensiun Jasa Marga</div>
                                <div class="small opacity-75">PT Jasa Marga (Persero) Tbk</div>
                            </div>
                        </div>
                        <p class="small opacity-75 mb-0" style="max-width: 38rem;">
                            Sistem ini digunakan untuk administrasi data pensiunan, perhitungan hak dana pensiun, dan pencatatan histori pembayaran oleh Divisi Keuangan. Sistem tidak melakukan transfer dana perbankan secara otomatis.
                        </p>
                    </div>

                    <div class="col-12 col-lg-4 text-lg-end">
                        <div class="small fw-semibold text-white mb-1">Butuh Pembaruan Data atau Rekening?</div>
                        <div class="small opacity-75 mb-3">Hubungi Bagian HRD atau Divisi Keuangan PT Jasa Marga (Persero) Tbk.</div>
                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm fw-bold px-3 py-2 text-navy">
                            Akses Portal Login
                        </a>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    </body>
</html>
