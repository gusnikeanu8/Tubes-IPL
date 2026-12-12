@props([
    'status' => 'Aktif',
    'interactive' => false,
    'nip' => '',
    'nama' => '',
    'action' => '',
])

@php
    $isAktif = strcasecmp((string) $status, 'Aktif') === 0;
    $label = $isAktif ? 'Aktif' : 'Pensiun';
    $variantClass = $isAktif ? 'status-pill--aktif' : 'status-pill--pensiun';
@endphp

@if ($interactive && $isAktif)
    <button
        type="button"
        class="status-pill {{ $variantClass }} hrd-status-btn"
        data-dialog-open="hrdStatusDialog"
        data-target-nip="{{ $nip }}"
        data-target-nama="{{ $nama }}"
        data-target-action="{{ $action }}"
        title="Klik untuk ubah status menjadi Pensiun"
    >
        {{ $label }}
    </button>
@else
    <span class="status-pill {{ $variantClass }}">{{ $label }}</span>
@endif
