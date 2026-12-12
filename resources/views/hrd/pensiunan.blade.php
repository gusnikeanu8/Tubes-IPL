@php
    $namaHrd ??= auth()->user()->nama ?? 'Bunga Cempaka';
    $data = require resource_path('views/hrd/partials/preview_data.php');
    $pensiunanList ??= $data['pensiunan'];
    $totalPensiunan ??= $data['summary']['total_pensiunan'];
    $golonganOptions ??= $data['golongan_options'];
    $statusOptions ??= $data['status_options'];
    $q ??= '';
    $statusFilter ??= '';
    $hasActiveFilter = $q !== '' || $statusFilter !== '';
    $hasUpdateRoute = \Illuminate\Support\Facades\Route::has('preview.hrd.pensiunan.update');
    $hasDestroyRoute = \Illuminate\Support\Facades\Route::has('preview.hrd.pensiunan.destroy');
@endphp

@extends('layouts.app')

@section('title', 'Data Pensiunan - JM RetirePlan')

@section('sidebar')
    @include('hrd.partials.sidebar', [
        'activeMenu' => 'pensiunan',
        'namaHrd' => $namaHrd,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Data Pensiunan</h1>
            <p class="dash-subtitle">Daftar peserta pensiunan, pencarian nama atau NIP, filter status, dan pengelolaan data.</p>
        </div>

        <div class="dash-header-actions">
            <x-hrd-bell-link :count="$jumlahNotifikasiBelumDibaca ?? null" />
            <button
                type="button"
                class="btn btn-warning btn-login-primary px-3"
                data-dialog-open="hrdAddDialog"
            >
                <x-icon name="plus-circle" :size="18" />
                <span>Tambah Data</span>
            </button>
        </div>
    </header>

    <x-hrd-flash-alert />

    {{-- Pencarian Nama / NIP & Filter Status --}}
    <section class="dash-panel mb-4" aria-label="Pencarian dan filter data pensiunan">
        <form method="GET" action="{{ route('preview.hrd.pensiunan.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="hrdSearchInput" class="dash-form-label">Cari Nama atau NIP</label>
                <div class="dash-search-box">
                    <x-icon name="search" :size="16" />
                    <input
                        id="hrdSearchInput"
                        name="q"
                        type="search"
                        value="{{ $q }}"
                        placeholder="Cari nama atau NIP"
                        aria-label="Cari nama atau NIP"
                    >
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label for="hrdStatusFilter" class="dash-form-label">Filter Status</label>
                <select
                    id="hrdStatusFilter"
                    name="status"
                    class="form-select dash-input"
                    aria-label="Filter status pensiunan"
                >
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $opt)
                        <option value="{{ $opt }}" @selected($statusFilter === $opt)>
                            {{ $opt }}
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
                <a
                    href="{{ route('preview.hrd.pensiunan.index') }}"
                    class="btn btn-outline-primary btn-login-outline w-100"
                >
                    Reset
                </a>
            </div>
        </form>
    </section>

    {{-- Tabel Data Pensiunan (Kolom E3) --}}
    <section class="dash-panel" aria-label="Tabel daftar data pensiunan">
        <div class="dash-panel-header flex-wrap">
            <h2 class="dash-panel-title">
                <x-icon name="users" :size="19" />
                <span>Daftar Pensiunan</span>
            </h2>
            <span class="dash-panel-chip">Menampilkan {{ count($pensiunanList) }} dari {{ $totalPensiunan }} data</span>
        </div>

        <div class="table-responsive">
            <table class="table dash-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama &amp; NIP</th>
                        <th>Golongan</th>
                        <th>Tanggal Pensiun</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pensiunanList as $index => $row)
                        @php
                            $isAktif = strcasecmp((string) ($row['status'] ?? ''), 'Aktif') === 0;
                            $updateUrl = $hasUpdateRoute
                                ? route('preview.hrd.pensiunan.update', ['nip' => $row['nip']])
                                : url('/preview/hrd/pensiunan/' . $row['nip']);
                            $destroyUrl = $hasDestroyRoute
                                ? route('preview.hrd.pensiunan.destroy', ['nip' => $row['nip']])
                                : url('/preview/hrd/pensiunan/' . $row['nip']);
                            $statusUrl = route('preview.hrd.pensiunan.status', ['nip' => $row['nip']]);
                            $tanggalFormatted = view('components.indonesian-date', ['date' => $row['tanggal_pensiunan'] ?? null])->render();
                        @endphp
                        <tr
                            data-pensiunan-row
                            data-nip="{{ $row['nip'] }}"
                            data-nama="{{ $row['nama'] }}"
                            data-golongan="{{ $row['golongan'] }}"
                            data-tanggal-pensiunan="{{ $row['tanggal_pensiunan'] ?? '' }}"
                            data-tanggal-label="{{ trim($tanggalFormatted) }}"
                            data-status="{{ $row['status'] }}"
                            data-nama-bank="{{ $row['nama_bank'] ?? '-' }}"
                            data-nomor-rekening="{{ $row['nomor_rekening'] ?? '-' }}"
                            data-nama-pemilik-rekening="{{ $row['nama_pemilik_rekening'] ?? '-' }}"
                            data-update-url="{{ $updateUrl }}"
                            data-destroy-url="{{ $destroyUrl }}"
                            data-status-url="{{ $statusUrl }}"
                        >
                            <td class="fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold">{{ $row['nama'] }}</div>
                                <div class="text-muted small">NIP {{ $row['nip'] }}</div>
                            </td>
                            <td class="fw-semibold text-nowrap">{{ $row['golongan'] }}</td>
                            <td class="text-nowrap">
                                <x-indonesian-date :date="$row['tanggal_pensiunan'] ?? null" />
                            </td>
                            <td>
                                <x-hrd-status-pill :status="$row['status']" />
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="hrd-action-group">
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-dash-sm hrd-icon-btn"
                                        data-dialog-open="hrdDetailDialog"
                                        aria-label="Detail {{ $row['nama'] }}"
                                        title="Lihat Detail"
                                    >
                                        <x-icon name="eye" :size="15" />
                                        <span class="d-none d-xl-inline">Detail</span>
                                    </button>

                                    @if ($isAktif)
                                        <button
                                            type="button"
                                            class="btn btn-outline-success btn-dash-sm hrd-icon-btn"
                                            data-dialog-open="hrdStatusDialog"
                                            aria-label="Ubah status {{ $row['nama'] }}"
                                            title="Ubah Status ke Pensiun"
                                        >
                                            <x-icon name="check-circle" :size="15" />
                                            <span class="d-none d-xl-inline">Ubah Status</span>
                                        </button>
                                    @endif

                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-dash-sm hrd-icon-btn"
                                        data-dialog-open="hrdEditDialog"
                                        aria-label="Edit {{ $row['nama'] }}"
                                        title="Edit Data"
                                    >
                                        <x-icon name="pencil" :size="15" />
                                        <span class="d-none d-xl-inline">Edit</span>
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-dash-sm hrd-icon-btn hrd-icon-btn--danger"
                                        data-dialog-open="hrdDeleteDialog"
                                        aria-label="Hapus {{ $row['nama'] }}"
                                        title="Hapus Data"
                                    >
                                        <x-icon name="trash" :size="15" />
                                        <span class="d-none d-xl-inline">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Data pensiunan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('hrd.partials.dialogs', [
        'golonganOptions' => $golonganOptions,
        'statusOptions' => $statusOptions,
    ])
@endsection
