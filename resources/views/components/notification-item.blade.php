@props([
    'item',
    'readUrl' => '#',
])

@php
    $isUnread = ! ($item['dibaca'] ?? false);
@endphp

<article @class(['notif-card', 'is-unread' => $isUnread]) data-notification-item>
    <div class="min-w-0 flex-grow-1">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h3 class="h6 fw-bold text-navy mb-0">{{ $item['judul'] }}</h3>
            @if ($isUnread)
                <span class="status-pill status-pill--belum">
                    <x-icon name="bell" :size="12" />
                    <span>Belum dibaca</span>
                </span>
            @else
                <span class="text-muted small fw-semibold">Sudah dibaca</span>
            @endif
        </div>

        <p class="small text-navy mb-1">{{ $item['pesan'] }}</p>
        <div class="small text-muted d-inline-flex align-items-center gap-1">
            <x-icon name="clock" :size="13" />
            <span>{{ $item['waktu'] }}</span>
        </div>
    </div>

    @if ($isUnread)
        <form method="POST" action="{{ $readUrl }}" class="m-0 flex-shrink-0">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-outline-primary btn-dash-sm hrd-icon-btn">
                <x-icon name="check" :size="14" />
                <span>Tandai sudah dibaca</span>
            </button>
        </form>
    @endif
</article>
