@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $data = require resource_path('views/keuangan/partials/preview_data.php');
    $pensiunanGaji ??= $data['pensiunan_gaji'];
    $totalData = count($pensiunanGaji);
@endphp

@extends('layouts.app')

@section('title', 'Data Pensiunan, Gaji & Rekening - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'rekening',
        'namaPetugas' => $namaPetugas,
    ])
@endsection

@section('content')
    <div data-table-filter>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Data Pensiunan, Gaji &amp; Rekening</h1>
                <p class="dash-subtitle">Referensi data pensiunan, gaji pensiun, dan rekening tujuan untuk kebutuhan verifikasi Divisi Keuangan.</p>
            </div>
        </header>

        {{-- 3 Kartu Ringkas --}}
        <section class="row g-3 mb-4" aria-label="Ringkasan data referensi">
            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--navy">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--success">
                            <x-icon name="users" :size="20" />
                        </div>
                        <p class="kpi-label">Total Pensiunan Ditampilkan</p>
                        <p class="kpi-value mb-0">{{ $totalData }} Pensiunan</p>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--ocean">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--ocean">
                            <x-icon name="wallet" :size="20" />
                        </div>
                        <p class="kpi-label">Komponen Gaji Dasar</p>
                        <p class="kpi-value mb-0">Pokok + Tunjangan</p>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--amber">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--amber">
                            <x-icon name="credit-card" :size="20" />
                        </div>
                        <p class="kpi-label">Data Rekening Terhubung</p>
                        <p class="kpi-value mb-0">{{ $totalData }} Rekening</p>
                    </div>
                </article>
            </div>
        </section>

        {{-- Filter Pencarian --}}
        <section class="dash-panel mb-4" aria-label="Filter data pensiunan dan rekening">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-7">
                    <label for="rekSearch" class="dash-form-label">Cari Pensiunan / NIP / Jabatan / Rekening</label>
                    <div class="dash-search-box" style="min-height: 2.75rem;">
                        <x-icon name="search" :size="16" />
                        <input id="rekSearch" type="search" placeholder="Cari nama, NIP, jabatan, nomor rekening, atau bank..." data-filter-search>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label for="rekBank" class="dash-form-label">Filter Bank</label>
                    <select id="rekBank" class="form-select dash-input" style="min-height: 2.75rem;" data-filter-status>
                        <option value="all">Semua Bank</option>
                        <option value="bank mandiri">Bank Mandiri</option>
                        <option value="bri">BRI</option>
                        <option value="bni">BNI</option>
                        <option value="bca">BCA</option>
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <a href="{{ auth()->check() && Route::has('keuangan.rekening') ? route('keuangan.rekening') : route('preview.keuangan.rekening') }}" class="btn btn-outline-primary btn-login-outline w-100" style="min-height: 2.75rem;">
                        Reset
                    </a>
                </div>
            </div>
        </section>

        {{-- Tabel Data Pensiunan, Gaji, dan Rekening --}}
        <section class="dash-panel" aria-label="Daftar data pensiunan, gaji, dan rekening">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">
                    <x-icon name="credit-card" :size="19" />
                    <span>Referensi Pensiunan, Gaji Pensiun &amp; Rekening</span>
                </h2>
                <span class="dash-panel-chip">Data Terdaftar</span>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>Pensiunan</th>
                            <th>Jabatan &amp; Golongan</th>
                            <th>Gaji Pokok &amp; Tunjangan</th>
                            <th>Total Gaji</th>
                            <th>Rekening Bank</th>
                            <th class="text-end">Status Pensiunan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pensiunanGaji as $item)
                            <tr
                                data-filter-row
                                data-search-text="{{ $item['nip'] . ' ' . $item['nama'] . ' ' . $item['jabatan'] . ' ' . $item['nama_bank'] . ' ' . $item['nomor_rekening'] }}"
                                data-status="{{ strtolower($item['nama_bank']) }}"
                            >
                                <td>
                                    <div class="fw-bold">{{ $item['nama'] }}</div>
                                    <div class="text-muted small">NIP: {{ $item['nip'] }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $item['jabatan'] }}</div>
                                    <div class="text-muted small">Gol. {{ $item['golongan'] }}</div>
                                </td>
                                <td class="small text-muted text-nowrap">
                                    Pokok: {{ $item['pokok_fmt'] }}<br>
                                    Tunjangan: {{ $item['tunjangan_fmt'] }}
                                </td>
                                <td class="fw-bold text-nowrap">{{ $item['total_fmt'] }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $item['nama_bank'] }}</div>
                                    <div class="text-muted small">{{ $item['nomor_rekening'] }} · a.n. {{ $item['nama_pemilik_rekening'] }}</div>
                                </td>
                                <td class="text-end">
                                    <span class="status-pill status-pill--{{ strtolower($item['status']) }}">{{ $item['status'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="d-none" data-filter-empty>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada data pensiunan yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
