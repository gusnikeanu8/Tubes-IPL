@php
    $namaHrd ??= auth()->user()->nama ?? 'Bunga Cempaka';
    $data = require resource_path('views/hrd/partials/preview_data.php');
    $berkasList ??= $data['berkas_verifikasi'];
    $verifikasiStatusOptions ??= $data['verifikasi_status_options'];
    $verifikasiSummary ??= $data['verifikasi_summary'];
    $statusFilter ??= '';
    $indexUrl = \Illuminate\Support\Facades\Route::has('preview.hrd.verifikasi.index')
        ? route('preview.hrd.verifikasi.index')
        : url('/preview/hrd/verifikasi');
    $hasDecisionRoute = \Illuminate\Support\Facades\Route::has('preview.hrd.verifikasi.decision');
@endphp

@extends('layouts.app')

@section('title', 'Verifikasi Data - JM RetirePlan')

@section('sidebar')
    @include('hrd.partials.sidebar', [
        'activeMenu' => 'verifikasi',
        'namaHrd' => $namaHrd,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Verifikasi Data</h1>
            <p class="dash-subtitle">Daftar berkas pengajuan pensiunan untuk persetujuan atau penolakan oleh HRD.</p>
        </div>

        <div class="dash-header-actions">
            <x-hrd-bell-link :count="$jumlahNotifikasiBelumDibaca ?? null" />
        </div>
    </header>

    <x-hrd-flash-alert />

    {{-- Filter Status Verifikasi (E9) --}}
    <section class="dash-panel mb-4" aria-label="Filter status berkas verifikasi">
        <form method="GET" action="{{ $indexUrl }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="verStatusFilter" class="dash-form-label">Filter Status Verifikasi</label>
                <select
                    id="verStatusFilter"
                    name="status"
                    class="form-select dash-input"
                    aria-label="Filter status berkas"
                >
                    <option value="">Semua Status</option>
                    @foreach ($verifikasiStatusOptions as $opt)
                        <option value="{{ $opt }}" @selected($statusFilter === $opt)>
                            {{ $opt }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3">
                <button type="submit" class="btn btn-warning btn-login-primary w-100">
                    <x-icon name="search" :size="16" />
                    <span>Terapkan</span>
                </button>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ $indexUrl }}" class="btn btn-outline-primary btn-login-outline w-100">
                    Reset
                </a>
            </div>
        </form>
    </section>

    {{-- Tabel Verifikasi Berkas (E9) --}}
    <section class="dash-panel" aria-label="Tabel berkas verifikasi data pensiunan">
        <div class="dash-panel-header flex-wrap">
            <h2 class="dash-panel-title">
                <x-icon name="file-text" :size="19" />
                <span>Daftar Berkas Verifikasi</span>
            </h2>
            <span class="dash-panel-chip">Menunggu: {{ $verifikasiSummary['menunggu_count'] }} dari {{ $verifikasiSummary['total_count'] }} berkas</span>
        </div>

        <div class="table-responsive">
            <table class="table dash-table">
                <thead>
                    <tr>
                        <th>Pensiunan</th>
                        <th>Jenis Berkas</th>
                        <th>Tanggal Diajukan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($berkasList as $row)
                        @php
                            $isPending = strcasecmp((string) ($row['status'] ?? ''), 'Menunggu') === 0;
                            $decisionUrl = $hasDecisionRoute
                                ? route('preview.hrd.verifikasi.decision', ['id' => $row['id']])
                                : url('/preview/hrd/verifikasi/' . $row['id'] . '/decision');
                        @endphp
                        <tr
                            data-verifikasi-row
                            data-id="{{ $row['id'] }}"
                            data-nip="{{ $row['nip'] }}"
                            data-nama="{{ $row['nama'] }}"
                            data-jenis-berkas="{{ $row['jenis_berkas'] }}"
                            data-decision-url="{{ $decisionUrl }}"
                        >
                            <td>
                                <div class="fw-bold">{{ $row['nama'] }}</div>
                                <div class="text-muted small">NIP {{ $row['nip'] }}</div>
                            </td>
                            <td class="fw-semibold">{{ $row['jenis_berkas'] }}</td>
                            <td class="text-nowrap">
                                <x-indonesian-date :date="$row['tanggal_diajukan'] ?? null" />
                            </td>
                            <td>
                                <x-hrd-verifikasi-pill :status="$row['status']" />
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($isPending)
                                    <div class="hrd-action-group">
                                        <button
                                            type="button"
                                            class="btn btn-outline-success btn-dash-sm hrd-icon-btn"
                                            data-dialog-open="hrdVerifikasiDialog"
                                            data-decision="disetujui"
                                            data-decision-label="menyetujui"
                                            aria-label="Setujui {{ $row['jenis_berkas'] }} {{ $row['nama'] }}"
                                        >
                                            <x-icon name="check" :size="15" />
                                            <span>Setujui</span>
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-dash-sm hrd-icon-btn hrd-icon-btn--danger"
                                            data-dialog-open="hrdVerifikasiDialog"
                                            data-decision="ditolak"
                                            data-decision-label="menolak"
                                            aria-label="Tolak {{ $row['jenis_berkas'] }} {{ $row['nama'] }}"
                                        >
                                            <x-icon name="x" :size="15" />
                                            <span>Tolak</span>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada berkas verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('hrd.partials.verifikasi-dialog')
@endsection
