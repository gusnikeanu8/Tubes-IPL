@php
    $flashMessage = session('status') ?? session('success');
    $errorMessage = session('error');
@endphp

@if ($errorMessage)
    <div class="alert alert-danger py-2 px-3 mb-4" role="alert" aria-live="assertive">
        <x-icon name="alert-circle" :size="18" />
        <span>{{ $errorMessage }}</span>
    </div>
@elseif ($flashMessage)
    <div class="alert alert-success hrd-alert-success py-2 px-3 mb-4 d-flex align-items-center gap-2" role="status" aria-live="polite">
        <x-icon name="check-circle" :size="18" />
        <span>{{ $flashMessage }}</span>
    </div>
@endif
