@props([
    'count' => null,
    'available' => true,
])

@php
    if ($count === null) {
        $preview = require resource_path('views/hrd/partials/preview_data.php');
        $count = $preview['jumlah_notifikasi_belum_dibaca'];
    }
    $unreadCount = max(0, (int) $count);
    $href = \Illuminate\Support\Facades\Route::has('preview.hrd.notifikasi.index')
        ? route('preview.hrd.notifikasi.index')
        : url('/preview/hrd/notifikasi');
    $ariaLabel = $unreadCount > 0
        ? "Pusat Notifikasi ({$unreadCount} belum dibaca)"
        : 'Pusat Notifikasi (semua sudah dibaca)';
@endphp

@if (!$available)
    <span
        class="dash-notif-btn"
        aria-label="Pusat Notifikasi belum tersedia"
        aria-disabled="true"
        title="Notifikasi HRD belum terhubung ke database"
    >
        <x-icon name="bell" :size="18" />
    </span>
@else
<a
    href="{{ $href }}"
    class="dash-notif-btn"
    aria-label="{{ $ariaLabel }}"
    title="{{ $ariaLabel }}"
    data-hrd-bell
>
    <x-icon name="bell" :size="18" />
    @if ($unreadCount > 0)
        <span class="dash-notif-count" data-hrd-bell-count>{{ $unreadCount }}</span>
    @endif
</a>
@endif
