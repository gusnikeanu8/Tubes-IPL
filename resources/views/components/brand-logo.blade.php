@props([
    'size' => 'kecil',
    'src' => 'images/logo.png',
    'alt' => 'Logo',
])

@php
    $sizeClass = $size === 'besar' ? 'brand-logo--lg' : 'brand-logo--sm';
    $iconSize = $size === 'besar' ? 44 : 20;
    // Pengecualian presentasional: tampilkan placeholder saat aset logo belum tersedia.
    $hasLogoFile = is_file(public_path($src));
@endphp

<div {{ $attributes->class(['brand-logo', $sizeClass, 'brand-logo--has-image' => $hasLogoFile]) }}>
    @if ($hasLogoFile)
        <img src="{{ asset($src) }}" alt="{{ $alt }}" class="brand-logo-img">
    @else
        <div class="brand-logo-placeholder" role="img" aria-label="{{ $alt }}">
            <x-icon name="image" :size="$iconSize" />
            <span class="brand-logo-placeholder-text">Logo</span>
        </div>
    @endif
</div>
