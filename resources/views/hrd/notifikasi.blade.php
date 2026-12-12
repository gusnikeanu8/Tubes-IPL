@php
    $namaHrd ??= auth()->user()->nama ?? 'Bunga Cempaka';
    $data = require resource_path('views/hrd/partials/preview_data.php');
    $notifikasiList ??= $data['notifikasi'];
    $jumlahNotifikasiBelumDibaca ??= $data['jumlah_notifikasi_belum_dibaca'];
    $hasReadRoute = \Illuminate\Support\Facades\Route::has('preview.hrd.notifikasi.read');
    $readAllUrl = \Illuminate\Support\Facades\Route::has('preview.hrd.notifikasi.read-all')
        ? route('preview.hrd.notifikasi.read-all')
        : url('/preview/hrd/notifikasi/read-all');
@endphp

@extends('layouts.app')

@section('title', 'Pusat Notifikasi - JM RetirePlan')

@section('sidebar')
    @include('hrd.partials.sidebar', [
        'activeMenu' => 'notifikasi',
        'namaHrd' => $namaHrd,
        'jumlahNotifikasiBelumDibaca' => $jumlahNotifikasiBelumDibaca,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Pusat Notifikasi</h1>
            <p class="dash-subtitle">Pembaruan aktivitas verifikasi berkas dan data kepesertaan pensiunan HRD.</p>
        </div>

        <div class="dash-header-actions">
            <x-hrd-bell-link :count="$jumlahNotifikasiBelumDibaca" />

            @if ($jumlahNotifikasiBelumDibaca > 0)
                <form method="POST" action="{{ $readAllUrl }}" class="m-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-warning btn-login-primary px-3">
                        <x-icon name="check-circle" :size="17" />
                        <span>Tandai semua dibaca</span>
                    </button>
                </form>
            @endif
        </div>
    </header>

    <x-hrd-flash-alert />

    <section class="dash-panel" aria-label="Daftar notifikasi HRD">
        <div class="dash-panel-header flex-wrap">
            <h2 class="dash-panel-title">
                <x-icon name="bell" :size="19" />
                <span>Daftar Notifikasi</span>
            </h2>
            <span class="dash-panel-chip">Belum dibaca: {{ $jumlahNotifikasiBelumDibaca }}</span>
        </div>

        <div class="d-flex flex-column gap-3">
            @forelse ($notifikasiList as $item)
                @php
                    $readUrl = $hasReadRoute
                        ? route('preview.hrd.notifikasi.read', ['id' => $item['id']])
                        : url('/preview/hrd/notifikasi/' . $item['id'] . '/read');
                @endphp
                <x-notification-item :item="$item" :read-url="$readUrl" />
            @empty
                <div class="text-center text-muted py-4">
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>
    </section>
@endsection
