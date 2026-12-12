@php
    $flashMessage = session('status') ?? session('success');
@endphp

@if ($flashMessage)
    <div class="alert alert-success hrd-alert-success py-2 px-3 mb-4 d-flex align-items-center gap-2" role="status" aria-live="polite">
        <x-icon name="check-circle" :size="18" />
        <span>{{ $flashMessage }}</span>
    </div>
@endif
