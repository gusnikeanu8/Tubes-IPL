@php
    use App\Services\PensiunanPortalService;

    $namaPensiunan = $pensiunan?->nama ?? $user->nama;
@endphp

@extends('layouts.app')

@section('title', 'Profil & Rekening - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'profil',
        'namaPensiunan' => $namaPensiunan,
        'jumlahHistori' => $jumlahHistori ?? 0,
        'jumlahBerkasMenunggu' => $jumlahBerkasMenunggu ?? 0,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Profil Kepesertaan &amp; Rekening</h1>
            <p class="dash-subtitle">Informasi identitas kepegawaian, akun pengguna, dan rekening bank penerima</p>
        </div>

        <div class="dash-header-actions no-print">
            <a href="{{ route('dashboard.pensiunan') }}" class="btn btn-outline-primary btn-dash-sm px-3 py-2">
                <x-icon name="arrow-left" :size="16" />
                <span>Kembali ke Ringkasan</span>
            </a>
        </div>
    </header>

    @if (! $pensiunan)
        <div class="alert alert-warning" role="alert">
            Akun Anda ({{ $user->email }}) belum terhubung dengan data pensiunan pada sistem. Silakan hubungi bagian HRD.
        </div>
    @else
        <section class="row g-3" aria-label="Detail profil dan rekening pensiunan">
            <div class="col-12 col-lg-7">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="user" :size="19" />
                            <span>Data Kepesertaan Pensiunan</span>
                        </h2>
                        <span class="status-pill status-pill--{{ strtolower($pensiunan->status) === 'aktif' ? 'aktif' : 'menunggu' }}">
                            {{ $pensiunan->status }}
                        </span>
                    </div>

                    <div class="payout-breakdown-row">
                        <span class="text-muted">NIP</span>
                        <span class="fw-bold text-navy">{{ $pensiunan->nip }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Nama Lengkap</span>
                        <span class="fw-semibold">{{ $pensiunan->nama }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Email Akun Login</span>
                        <span class="fw-semibold">{{ $user->email }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Golongan</span>
                        <span class="fw-semibold">{{ $pensiunan->golongan }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Jabatan Terakhir</span>
                        <span class="fw-semibold">{{ $gaji?->jabatan ?? '-' }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Masuk Kerja</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_masuk, true) }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Tanggal Pensiun</span>
                        <span class="fw-semibold">{{ PensiunanPortalService::formatTanggal($pensiunan->tanggal_pensiunan, true) }}</span>
                    </div>
                    <div class="payout-breakdown-row">
                        <span class="text-muted">Estimasi Masa Kerja</span>
                        <span class="fw-semibold">
                            @if ($estimasiMasaKerja)
                                {{ $estimasiMasaKerja['tahun_aktual'] }} thn {{ $estimasiMasaKerja['sisa_bulan'] }} bln (dibulatkan {{ $estimasiMasaKerja['tahun_bulat'] }} tahun)
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="payout-breakdown-row border-bottom-0">
                        <span class="text-muted">Petugas HRD Pencatat</span>
                        <span class="fw-semibold">{{ $pensiunan->hrd?->nama ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="dash-panel d-flex flex-column justify-content-between">
                    <div>
                        <div class="dash-panel-header">
                            <h2 class="dash-panel-title">
                                <x-icon name="credit-card" :size="19" />
                                <span>Informasi Rekening Bank</span>
                            </h2>
                            <span class="dash-panel-chip">Read-Only</span>
                        </div>

                        <div class="payout-bank-card mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="payout-bank-chip" aria-hidden="true"></span>
                                <span class="small fw-semibold opacity-90">{{ $pensiunan->nama_bank ?? 'Belum Diisi' }}</span>
                            </div>

                            <div class="small opacity-75">Nomor Rekening</div>
                            <div class="payout-account-number mb-3">{{ $pensiunan->nomor_rekening ?? '-' }}</div>

                            <div>
                                <div class="small opacity-75">Atas Nama Pemilik Rekening</div>
                                <div class="fw-bold">{{ $pensiunan->nama_pemilik_rekening ?? $pensiunan->nama }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="report-audit-box">
                        <div class="fw-semibold text-navy mb-1">Perubahan Data &amp; Rekening</div>
                        <p class="small text-muted mb-0">
                            Sesuai kebijakan sistem, pembaruan data kepesertaan maupun nomor rekening pensiunan hanya dapat dilakukan oleh bagian HRD. Silakan ajukan pembaruan ke HRD apabila terdapat perubahan data.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
