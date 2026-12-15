@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $kandidatPembayaran ??= $data['kandidat_pembayaran'];
    $selectedNip = old('nip', request('nip', $kandidatPembayaran[0]['nip'] ?? ''));
    $formAction ??= route('preview.keuangan.pembayaran.store');
    $pembayaranListHref = auth()->check() && Route::has('keuangan.pembayaran')
        ? route('keuangan.pembayaran')
        : route('preview.keuangan.pembayaran');
@endphp

@extends('layouts.app')

@section('title', 'Catat Histori Pembayaran - JM RetirePlan')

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
                <h1 class="dash-greeting">Catat Histori Pembayaran</h1>
                <p class="dash-subtitle">Pencatatan pembayaran manfaat pensiun berdasarkan hasil perhitungan UP &amp; UPMK.</p>
            </div>

            <div class="dash-header-actions">
                <a href="{{ $pembayaranListHref }}" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;">
                    <x-icon name="arrow-left" :size="17" />
                    <span>Kembali ke Histori</span>
                </a>
            </div>
        </header>

        @if (session('status'))
            <x-alert type="success" :message="session('status')" />
        @endif

        @if ($errors->hasAny(['id_perhitungan', 'pembayaran']))
            <x-alert
                type="danger"
                :message="$errors->first('id_perhitungan') ?: $errors->first('pembayaran')"
            />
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
                    <span class="status-pill status-pill--berhasil">Data Terhitung</span>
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
                                    data-ref="{{ $item['suggested_ref'] }}"
                                >
                                    NIP {{ $item['nip'] }} — {{ $item['nama'] }} (ID Hitung #{{ $item['id_perhitungan'] }} · Hak: Rp {{ number_format($item['total'], 0, ',', '.') }})
                                </option>
                            @empty
                                <option value="">Belum ada hasil perhitungan yang tersedia untuk dicatat</option>
                            @endforelse
                        </select>
                        @error('nip')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">
                            Hanya menampilkan pensiunan yang sudah memiliki hasil perhitungan UP &amp; UPMK.
                            <a href="{{ auth()->check() && Route::has('keuangan.perhitungan') ? route('keuangan.perhitungan') : route('preview.keuangan.perhitungan') }}" class="dash-panel-link ms-1">Buka Perhitungan →</a>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="report-audit-box">
                            <div class="small text-muted">Rekening Terdaftar (Referensi)</div>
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

            {{-- Langkah 2: Parameter Pencatatan Histori Pembayaran --}}
            <section class="dash-panel" aria-label="Parameter pencatatan histori pembayaran">
                <div class="dash-panel-header">
                    <h2 class="dash-panel-title">
                        <x-icon name="wallet" :size="19" />
                        <span>2. Data Pencatatan Pembayaran</span>
                    </h2>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label for="no_referensi" class="dash-form-label">Nomor Referensi Pembayaran *</label>
                        <input
                            id="no_referensi"
                            name="no_referensi"
                            type="text"
                            maxlength="50"
                            value="{{ old('no_referensi') }}"
                            placeholder="Contoh: TRX-000011"
                            class="form-control dash-input @error('no_referensi') is-invalid @enderror"
                            data-create-ref
                            required
                        >
                        @error('no_referensi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Wajib diisi dan bersifat unik untuk setiap pembayaran.</div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="tanggal" class="dash-form-label">Tanggal Pembayaran *</label>
                        <input
                            id="tanggal"
                            name="tanggal"
                            type="date"
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                            class="form-control dash-input @error('tanggal') is-invalid @enderror"
                            required
                        >
                        @error('tanggal')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="jumlah" class="dash-form-label">Jumlah Pembayaran (Rupiah) *</label>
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

                    <div class="col-12 col-md-6">
                        <span class="dash-form-label d-block">Status Pembayaran *</span>
                        <div class="payout-status-grid">
                            <div>
                                <input class="payout-status-radio" type="radio" name="status" id="statusBerhasil" value="Berhasil" @checked(old('status', 'Berhasil') === 'Berhasil')>
                                <label class="payout-status-option" for="statusBerhasil">Berhasil</label>
                            </div>
                            <div>
                                <input class="payout-status-radio" type="radio" name="status" id="statusDiproses" value="Diproses" @checked(old('status') === 'Diproses')>
                                <label class="payout-status-option" for="statusDiproses">Diproses</label>
                            </div>
                            <div>
                                <input class="payout-status-radio" type="radio" name="status" id="statusGagal" value="Gagal" @checked(old('status') === 'Gagal')>
                                <label class="payout-status-option" for="statusGagal">Gagal</label>
                            </div>
                        </div>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="report-audit-box mb-4">
                    <div class="small text-muted">
                        <strong>Catatan:</strong> Sistem mencatat data administrasi histori pembayaran beserta identitas petugas keuangan dan tidak melakukan transfer dana otomatis ke bank.
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ $pembayaranListHref }}" class="btn btn-outline-primary btn-login-outline px-4" style="min-height: 2.85rem;">
                        Batalkan
                    </a>
                    <button type="submit" class="btn btn-warning btn-login-primary px-4" style="min-height: 2.85rem;" @disabled(empty($kandidatPembayaran))>
                        <x-icon name="check-circle" :size="18" />
                        <span>Simpan Catatan Pembayaran</span>
                    </button>
                </div>
            </section>
        </form>
    </div>
@endsection
