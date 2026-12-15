@props([
    'id',
    'title',
    'subtitle' => null,
    'size' => 'md',
    'variant' => 'default',
    'openOnLoad' => false,
    'closeLabel' => null,
    'icon' => null,
])

@php
    $sizeClass = $size === 'sm' ? 'hrd-dialog--sm' : '';
    $isConfirm = $variant === 'confirm';
    $titleId = $id . 'Title';
    $resolvedCloseLabel = $closeLabel ?? ('Tutup dialog ' . $title);
@endphp

<dialog
    id="{{ $id }}"
    {{ $attributes->class(['hrd-dialog', $sizeClass]) }}
    aria-labelledby="{{ $titleId }}"
    data-dialog
    data-open-on-load="{{ $openOnLoad ? 'true' : 'false' }}"
>
    <div @class(['hrd-dialog-card', 'text-center' => $isConfirm])>
        @if ($isConfirm)
            @if ($icon)
                <div class="hrd-dialog-icon mx-auto mb-3">
                    <x-icon :name="$icon" :size="26" />
                </div>
            @endif
            <h2 id="{{ $titleId }}" class="h5 fw-bold text-navy mb-2">{{ $title }}</h2>
            @if ($subtitle)
                <p class="small text-muted mb-3">{{ $subtitle }}</p>
            @endif
        @else
            <div class="d-flex align-items-start justify-content-between gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h2 id="{{ $titleId }}" class="h5 fw-bold text-navy mb-1">{{ $title }}</h2>
                    @if ($subtitle)
                        <p class="small text-muted mb-0">{{ $subtitle }}</p>
                    @endif
                </div>
                <button
                    type="button"
                    class="report-modal-close"
                    data-dialog-close
                    aria-label="{{ $resolvedCloseLabel }}"
                >
                    <x-icon name="x" :size="16" />
                </button>
            </div>
        @endif

        {{ $slot }}
    </div>
</dialog>
