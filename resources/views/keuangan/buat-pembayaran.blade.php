@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $kandidatPembayaran ??= $data['kandidat_pembayaran'];
    $selectedNip = old('nip', request('nip', $kandidatPembayaran[0]['nip'] ?? ''));
    $formAction ??= route('preview.keuangan.pembayaran.store');
    $isAuthKeuangan = auth()->check();
    $pembayaranHref = $isAuthKeuangan && Route::has('keuangan.pembayaran')
        ? route('keuangan.pembayaran')
        : route('preview.keuangan.pembayaran');
    $perhitunganHref = $isAuthKeuangan && Route::has('keuangan.perhitungan')
        ? route('keuangan.perhitungan')
        : route('preview.keuangan.perhitungan');
@endphp

@extends('layouts.app')

@section('title', 'Setujui Daftar Pencairan - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'buat-pembayaran',
        'namaPetugas' => $namaPetugas,
    ])
@endsection

@section('content')
    <div data-buat-pembayaran-page>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Setujui Daftar Pencairan</h1>
                <p class="dash-subtitle">Menyetujui hasil perhitungan UP &amp; UPMK untuk masuk ke Rekap Pencairan bulanan yang akan dikirim ke Kantor Pusat.</p>
            </div>

            <div class="dash-header-actions">
                <a href="{{ $pembayaranHref }}" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;">
                    <x-icon name="arrow-left" :size="17" />
                    <span>Kembali ke Rekap</span>
                </a>
            </div>
        </header>

        @if (session('status'))
            <x-alert type="success" :message="session('status')" />
        @endif

        <form method="POST" action="{{ $formAction }}" novalidate>
            @csrf
            <input type="hidden" name="id_perhitungan" value="{{ old('id_perhitungan') }}" data-create-id-perhitungan>

            {{-- Langkah 1: Pilih NIP & Hasil Perhitungan Terkait --}}
            <section class="dash-panel mb-4" aria-label="Pilih pensiunan dan hasil perhitungan">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="users" :size="19" />
                        <span>1. Pilih NIP &amp; Hasil Perhitungan Terkait</span>
                    </h2>
                    <span class="status-pill status-pill--disetujui">Terhitung Cabang</span>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="nip" class="dash-form-label">Pensiunan / NIP *</label>
                        <select id="nip" name="nip" class="form-select dash-input @error('nip') is-invalid @enderror" data-create-select>
                            @forelse ($kandidatPembayaran as $item)
                                <option
                                    value="{{ $item['nip'] }}"
                                    @selected($selectedNip == $item['nip'])
                                    data-id-perhitungan="{{ $item['id_perhitungan'] }}"
                                    data-bank="{{ $item['nama_bank'] }}"
                                    data-rek="{{ $item['nomor_rekening'] }}"
                                    data-pemilik="{{ $item['nama_pemilik_rekening'] }}"
                                    data-up="{{ $item['up'] }}"
                                    data-upmk="{{ $item['upmk'] }}"
                                    data-total="{{ $item['total'] }}"
                                >
                                    NIP {{ $item['nip'] }} — {{ $item['nama'] }} (ID Hitung #{{ $item['id_perhitungan'] }} · Hak: Rp {{ number_format($item['total'], 0, ',', '.') }})
                                </option>
                            @empty
                                <option value="">Belum ada hasil perhitungan yang menunggu persetujuan</option>
                            @endforelse
                        </select>
                        @error('nip')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">
                            Hanya menampilkan pensiunan yang sudah divalidasi HRD (status Aktif) dan memiliki hasil perhitungan UP &amp; UPMK.
                            <a href="{{ $perhitunganHref }}" class="dash-panel-link ms-1">Buka Perhitungan →</a>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="report-audit-box">
                            <div class="small text-muted">Rekening Terdaftar (Untuk Rekap Pusat)</div>
                            <div class="fw-bold text-navy" data-create-rekening>-</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="report-audit-box">
                            <div class="small text-muted">Nominal UP</div>
                            <div class="fw-bold text-navy" data-create-up>-</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="report-audit-box">
                            <div class="small text-muted">Nominal UPMK</div>
                            <div class="fw-bold text-navy" data-create-upmk>-</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Langkah 2: Parameter Persetujuan Daftar Pencairan --}}
            <section class="dash-panel" aria-label="Parameter persetujuan daftar pencairan">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="wallet" :size="19" />
                        <span>2. Parameter Persetujuan Pencairan Bulanan</span>
                    </h2>
                    <span class="dash-panel-chip">Status Otomatis: Disetujui</span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <label for="periode_bulan" class="dash-form-label">Periode Bulan Pencairan *</label>
                        <input
                            id="periode_bulan"
                            name="periode_bulan"
                            type="month"
                            value="{{ old('periode_bulan', now()->format('Y-m')) }}"
                            class="form-control dash-input @error('periode_bulan') is-invalid @enderror"
                            required
                        >
                        @error('periode_bulan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Menentukan pengelompokan bulan saat Export Rekap ke Kantor Pusat.</div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="tanggal_disetujui" class="dash-form-label">Tanggal Persetujuan *</label>
                        <input
                            id="tanggal_disetujui"
                            name="tanggal_disetujui"
                            type="date"
                            value="{{ old('tanggal_disetujui', now()->format('Y-m-d')) }}"
                            class="form-control dash-input @error('tanggal_disetujui') is-invalid @enderror"
                            required
                        >
                        @error('tanggal_disetujui')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="jumlah" class="dash-form-label">Nominal Pencairan (Rupiah) *</label>
                        <div class="input-group">
                            <span class="input-group-text dash-input bg-light fw-bold">Rp</span>
                            <input
                                id="jumlah"
                                name="jumlah"
                                type="number"
                                min="1"
                                step="1"
                                value="{{ old('jumlah') }}"
                                class="form-control dash-input @error('jumlah') is-invalid @enderror"
                                data-create-jumlah
                                required
                            >
                        </div>
                        @error('jumlah')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                            <span class="small text-muted">Isi otomatis:</span>
                            <button type="button" class="preset-chip" data-create-use-total>Sesuai Total UP + UPMK</button>
                        </div>
                    </div>
                </div>

                <div class="report-audit-box mb-4">
                    <div class="small text-muted">
                        <strong>Catatan Alur Pencairan:</strong> Data yang valid otomatis masuk ke tabel <code>rekap_pencairan</code> berstatus <strong>Disetujui</strong> tanpa input nomor referensi maupun status transfer manual. Selanjutnya gunakan tombol <strong>Export Rekap Pencairan (Excel/PDF)</strong> untuk dikirimkan ke bagian keuangan Kantor Pusat sebagai dasar transfer dana melalui layanan perbankan perusahaan.
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ $pembayaranHref }}" class="btn btn-outline-primary btn-login-outline px-4" style="min-height: 2.85rem;">
                        Batalkan
                    </a>
                    <button type="submit" class="btn btn-warning btn-login-primary px-4" style="min-height: 2.85rem;" @disabled(empty($kandidatPembayaran))>
                        <x-icon name="check-circle" :size="18" />
                        <span>Setujui Masuk Daftar Pencairan</span>
                    </button>
                </div>
            </section>
        </form>
    </div>
@endsection
