@props([
    'type' => 'danger',
    'message' => null,
])

@php
    $isSuccess = $type === 'success';
    $variantClass = $isSuccess
        ? 'app-alert--success'
        : ($type === 'danger' ? 'login-alert app-alert--danger' : "app-alert--{$type}");
@endphp

@if (filled($message) || $slot->isNotEmpty())
    <div
        {{ $attributes->class(['alert', "alert-{$type}", 'app-alert', $variantClass, 'd-flex', 'align-items-center', 'gap-2', 'py-2', 'px-3', 'mb-3']) }}
        role="{{ $isSuccess ? 'status' : 'alert' }}"
        aria-live="{{ $isSuccess ? 'polite' : 'assertive' }}"
    >
        <x-icon :name="$isSuccess ? 'check-circle' : 'alert-circle'" :size="18" class="flex-shrink-0" />
        <div>{{ $message ?? $slot }}</div>
    </div>
@endif
