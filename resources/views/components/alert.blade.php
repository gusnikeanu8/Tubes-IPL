@props([
    'type' => 'danger',
    'message' => null,
])

@if (filled($message) || $slot->isNotEmpty())
    <div {{ $attributes->class(['alert', "alert-{$type}", 'login-alert', 'py-2', 'px-3', 'mb-3']) }} role="alert">
        {{ $message ?? $slot }}
    </div>
@endif
