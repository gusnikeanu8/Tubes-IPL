@php
    $namaHrd ??= auth()->user()->nama ?? 'Bunga Cempaka';
    $data = require resource_path('views/hrd/partials/preview_data.php');
    $rekeningList ??= $data['pensiunan'];
    $allPensiunan ??= $data['pensiunan'];
    $totalRekening ??= $data['summary']['total_pensiunan'];
    $q ??= '';
    $nipFilter ??= '';
    $indexUrl = \Illuminate\Support\Facades\Route::has('preview.hrd.rekening.index')
        ? route('preview.hrd.rekening.index')
        : url('/preview/hrd/rekening');
    $hasUpdateRoute = \Illuminate\Support\Facades\Route::has('preview.hrd.rekening.update');
@endphp

@extends('layouts.app')

@section('title', 'Rekening Pensiunan - JM RetirePlan')

@section('sidebar')
    @include('hrd.partials.sidebar', [
        'activeMenu' => 'rekening',
        'namaHrd' => $namaHrd,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Rekening Pensiunan</h1>
            <p class="dash-subtitle">Daftar informasi rekening bank penerima dana pensiun per peserta.</p>
        </div>

        <div class="dash-header-actions">
            <x-hrd-bell-link :count="$jumlahNotifikasiBelumDibaca ?? null" />
        </div>
    </header>

    <x-hrd-flash-alert />

    {{-- Pencarian & Filter Pensiunan Tertentu (E8) --}}
    <section class="dash-panel mb-4" aria-label="Pencarian dan filter rekening pensiunan">
        <form method="GET" action="{{ $indexUrl }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="rekSearchInput" class="dash-form-label">Cari Nama, NIP, atau Bank</label>
                <div class="dash-search-box">
                    <x-icon name="search" :size="16" />
                    <input
                        id="rekSearchInput"
                        name="q"
                        type="search"
                        value="{{ $q }}"
                        placeholder="Cari nama, NIP, atau bank"
                        aria-label="Cari nama, NIP, atau bank"
                    >
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label for="rekNipFilter" class="dash-form-label">Pensiunan Tertentu</label>
                <select
                    id="rekNipFilter"
                    name="nip"
                    class="form-select dash-input"
                    aria-label="Filter pensiunan tertentu"
                >
                    <option value="">Semua Pensiunan</option>
                    @foreach ($allPensiunan as $opt)
                        <option value="{{ $opt['nip'] }}" @selected($nipFilter === $opt['nip'])>
                            {{ $opt['nama'] }} ({{ $opt['nip'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-warning btn-login-primary w-100">
                    <x-icon name="search" :size="16" />
                    <span>Terapkan</span>
                </button>
            </div>

            <div class="col-6 col-md-2">
                <a href="{{ $indexUrl }}" class="btn btn-outline-primary btn-login-outline w-100">
                    Reset
                </a>
            </div>
        </form>
    </section>

    {{-- Tabel Rekening Pensiunan (Kolom E8: tanpa status, toggle, atau hapus) --}}
    <section class="dash-panel" aria-label="Tabel daftar rekening pensiunan">
        <div class="dash-panel-header flex-wrap">
            <h2 class="dash-panel-title">
                <x-icon name="credit-card" :size="19" />
                <span>Daftar Rekening Terdaftar</span>
            </h2>
            <span class="dash-panel-chip">Menampilkan {{ count($rekeningList) }} dari {{ $totalRekening }} data</span>
        </div>

        <div class="table-responsive">
            <table class="table dash-table">
                <thead>
                    <tr>
                        <th>Pensiunan</th>
                        <th>Bank</th>
                        <th>Nomor Rekening</th>
                        <th>Nama Pemilik Rekening</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekeningList as $row)
                        @php
                            $rekeningUpdateUrl = $hasUpdateRoute
                                ? route('preview.hrd.rekening.update', ['nip' => $row['nip']])
                                : url('/preview/hrd/rekening/' . $row['nip']);
                            $namaBank = filled($row['nama_bank'] ?? null) ? $row['nama_bank'] : null;
                            $nomorRek = filled($row['nomor_rekening'] ?? null) ? $row['nomor_rekening'] : '-';
                            $namaPemilik = filled($row['nama_pemilik_rekening'] ?? null) ? $row['nama_pemilik_rekening'] : '-';
                        @endphp
                        <tr
                            data-pensiunan-row
                            data-nip="{{ $row['nip'] }}"
                            data-nama="{{ $row['nama'] }}"
                            data-nama-bank="{{ $namaBank ?? '-' }}"
                            data-nomor-rekening="{{ $nomorRek }}"
                            data-nama-pemilik-rekening="{{ $namaPemilik }}"
                            data-rekening-url="{{ $rekeningUpdateUrl }}"
                        >
                            <td>
                                <div class="fw-bold">{{ $row['nama'] }}</div>
                                <div class="text-muted small">NIP {{ $row['nip'] }}</div>
                            </td>
                            <td class="text-nowrap">
                                <x-bank-badge :bank="$namaBank" />
                            </td>
                            <td class="hrd-mono fw-semibold text-nowrap">{{ $nomorRek }}</td>
                            <td>{{ $namaPemilik }}</td>
                            <td class="text-end text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-dash-sm hrd-icon-btn"
                                    data-dialog-open="hrdRekeningDialog"
                                    aria-label="Edit rekening {{ $row['nama'] }}"
                                    title="Edit Rekening"
                                >
                                    <x-icon name="pencil" :size="15" />
                                    <span>Edit</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Data pensiunan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('hrd.partials.rekening-dialog')
@endsection
