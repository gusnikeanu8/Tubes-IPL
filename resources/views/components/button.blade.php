@props([
    'type' => 'button',
    'variant' => 'primary',
    'icon' => null,
    'iconPosition' => 'right',
    'disabled' => false,
])

@php
    $variantClass = $variant === 'outline'
        ? 'btn btn-outline-primary btn-login-outline w-100'
        : 'btn btn-warning btn-login-primary w-100';
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([$variantClass]) }}
    @disabled($disabled)
>
    @if ($icon && $iconPosition === 'left')
        <x-icon :name="$icon" :size="20" />
    @endif

    <span data-button-label>{{ $slot }}</span>

    @if ($icon && $iconPosition === 'right')
        <x-icon :name="$icon" :size="20" />
    @endif
</button>
