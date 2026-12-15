@props([
    'status' => 'Menunggu',
])

@php
    $normalized = strtolower((string) $status);
    $map = [
        'menunggu' => ['label' => 'Menunggu', 'class' => 'status-pill--menunggu', 'icon' => 'clock'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'status-pill--berhasil', 'icon' => 'check-circle'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'status-pill--gagal', 'icon' => 'alert-circle'],
    ];
    $cfg = $map[$normalized] ?? $map['menunggu'];
@endphp

<span class="status-pill {{ $cfg['class'] }}">
    <x-icon :name="$cfg['icon']" :size="13" />
    <span>{{ $cfg['label'] }}</span>
</span>
