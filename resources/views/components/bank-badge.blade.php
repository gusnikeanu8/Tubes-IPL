@props([
    'bank' => null,
])

@if (filled($bank))
    <span class="hrd-bank-badge">
        <x-icon name="bank" :size="14" />
        <span>{{ $bank }}</span>
    </span>
@else
    <span>-</span>
@endif
