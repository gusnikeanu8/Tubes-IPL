@props([
    'name',
    'size' => 20,
])

<svg
    {{ $attributes->merge([
        'aria-hidden' => 'true',
        'focusable' => 'false',
        'width' => $size,
        'height' => $size,
        'viewBox' => '0 0 24 24',
    ]) }}
>
    @switch($name)
        @case('user')
            <path
                fill="currentColor"
                d="M12 12a4.25 4.25 0 1 0 0-8.5 4.25 4.25 0 0 0 0 8.5Zm0 2c-4.42 0-8 2.24-8 5v.75c0 .69.56 1.25 1.25 1.25h13.5c.69 0 1.25-.56 1.25-1.25V19c0-2.76-3.58-5-8-5Z"
            />
            @break

        @case('lock')
            <path
                fill="currentColor"
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M7 10V7.5a5 5 0 0 1 10 0V10h.75c.97 0 1.75.78 1.75 1.75v7.5c0 .97-.78 1.75-1.75 1.75H6.25A1.75 1.75 0 0 1 4.5 19.25v-7.5C4.5 10.78 5.28 10 6.25 10H7Zm2 0h6V7.5a3 3 0 0 0-6 0V10Zm3 3.25a1.5 1.5 0 0 0-.75 2.8v1.45a.75.75 0 0 0 1.5 0v-1.45a1.5 1.5 0 0 0-.75-2.8Z"
            />
            @break

        @case('eye')
            <path
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12Z"
            />
            <circle
                cx="12"
                cy="12"
                r="3"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            />
            @break

        @case('eye-off')
            <path
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M17.94 17.94A10.6 10.6 0 0 1 12 19.5C5.6 19.5 2 12 2 12a19.7 19.7 0 0 1 4.61-5.64M9.9 5.72A9.8 9.8 0 0 1 12 5.5c6.4 0 10 6.5 10 6.5a19.8 19.8 0 0 1-3.16 4.19"
            />
            <path
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M14.12 14.12a3 3 0 1 1-4.24-4.24M3 3l18 18"
            />
            @break

        @case('arrow-right')
            <path
                fill="none"
                stroke="currentColor"
                stroke-width="2.2"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M5 12h14m-6-6 6 6-6 6"
            />
            @break

        @case('image')
            <rect
                x="3"
                y="4"
                width="18"
                height="16"
                rx="2"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            />
            <circle cx="8.5" cy="9.5" r="1.5" fill="currentColor" />
            <path
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="m21 16-5-5-4.5 4.5-2.5-2.5L3 19"
            />
            @break

        @case('google')
            <path
                fill="var(--color-google-blue)"
                d="M21.6 12.23c0-.7-.06-1.38-.18-2.03H12v3.84h5.38a4.6 4.6 0 0 1-2 3.02v2.51h3.23c1.89-1.74 2.99-4.3 2.99-7.34Z"
            />
            <path
                fill="var(--color-google-green)"
                d="M12 22c2.7 0 4.96-.9 6.61-2.43l-3.23-2.51c-.9.6-2.04.96-3.38.96-2.6 0-4.8-1.76-5.59-4.12H3.07v2.59A9.99 9.99 0 0 0 12 22Z"
            />
            <path
                fill="var(--color-google-yellow)"
                d="M6.41 13.9a5.99 5.99 0 0 1 0-3.8V7.51H3.07a10 10 0 0 0 0 8.98l3.34-2.59Z"
            />
            <path
                fill="var(--color-google-red)"
                d="M12 5.98c1.47 0 2.79.51 3.83 1.5l2.87-2.87C16.95 2.99 14.7 2 12 2a9.99 9.99 0 0 0-8.93 5.51l3.34 2.59c.79-2.36 2.99-4.12 5.59-4.12Z"
            />
            @break

        @case('grid')
            <rect x="3" y="3" width="7" height="7" rx="1.8" fill="none" stroke="currentColor" stroke-width="1.9" />
            <rect x="14" y="3" width="7" height="7" rx="1.8" fill="none" stroke="currentColor" stroke-width="1.9" />
            <rect x="3" y="14" width="7" height="7" rx="1.8" fill="none" stroke="currentColor" stroke-width="1.9" />
            <rect x="14" y="14" width="7" height="7" rx="1.8" fill="none" stroke="currentColor" stroke-width="1.9" />
            @break

        @case('calculator')
            <rect x="5" y="2.75" width="14" height="18.5" rx="2.25" fill="none" stroke="currentColor" stroke-width="1.9" />
            <rect x="8" y="6" width="8" height="3.25" rx="0.8" fill="currentColor" opacity="0.25" stroke="currentColor" stroke-width="1.5" />
            <circle cx="8.75" cy="13" r="1" fill="currentColor" />
            <circle cx="12" cy="13" r="1" fill="currentColor" />
            <circle cx="15.25" cy="13" r="1" fill="currentColor" />
            <circle cx="8.75" cy="16.75" r="1" fill="currentColor" />
            <circle cx="12" cy="16.75" r="1" fill="currentColor" />
            <circle cx="15.25" cy="16.75" r="1" fill="currentColor" />
            @break

        @case('wallet')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M3.5 7.5A2.5 2.5 0 0 1 6 5h11a1.5 1.5 0 0 1 1.5 1.5V9H6a2.5 2.5 0 0 1-2.5-2.5Z" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M3.5 7.5v10A2.5 2.5 0 0 0 6 20h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 19 9H6" />
            <circle cx="16.5" cy="14.5" r="1.25" fill="currentColor" />
            @break

        @case('history')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M3.5 12a8.5 8.5 0 1 0 2.5-6.01L3.5 8.5" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M3.5 4.5v4h4M12 7.5V12l3 2" />
            @break

        @case('bell')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 1 0-12 0c0 5-2 6.5-2 6.5h16s-2-1.5-2-6.5Z" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M10 19a2 2 0 0 0 4 0" />
            @break

        @case('calendar')
            <rect x="3.5" y="5" width="17" height="15.5" rx="2.25" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M8 3.25v3.5M16 3.25v3.5M3.5 9.75h17" />
            @break

        @case('trend-up')
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3.5 16.5 9.5 10.5l4 4 7-7" />
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M15.5 7.5h5v5" />
            @break

        @case('users')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M15.5 19.5v-1.25A3.75 3.75 0 0 0 11.75 14.5h-4.5A3.75 3.75 0 0 0 3.5 18.25v1.25" />
            <circle cx="9.5" cy="8.25" r="3.25" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M20.5 19.5v-1.1a3.25 3.25 0 0 0-2.5-3.16M15.5 5.2a3.25 3.25 0 0 1 0 6.1" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.75" />
            @break

        @case('check-circle')
            <circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m8.75 12.25 2.25 2.25 4.5-4.75" />
            @break

        @case('bank')
            <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M3.5 9.5 12 4l8.5 5.5H3.5Z" />
            <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M6 12v5.5M10 12v5.5M14 12v5.5M18 12v5.5M3.5 20h17" />
            @break

        @case('logout')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M15 4.5h3a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-3M10.5 16.5 15 12l-4.5-4.5M15 12H4" />
            @break

        @case('menu')
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            @break

        @case('plus')
            <path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" d="M12 5v14M5 12h14" />
            @break

        @case('search')
            <circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="m16 16 4.25 4.25" />
            @break

        @case('file-text')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M6.5 3.5h7.5L18.5 8v12.5a1 1 0 0 1-1 1h-11a1 1 0 0 1-1-1v-16a1 1 0 0 1 1-1Z" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M14 3.5V8h4.5" />
            <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M8.5 12h7M8.5 15.5h7M8.5 19h4.5" />
            @break

        @case('refresh')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M20 11a8 8 0 0 0-14.5-4.6L3.5 8.5M3.5 4.5v4h4M4 13a8 8 0 0 0 14.5 4.6l2-2.1M20.5 19.5v-4h-4" />
            @break

        @case('download')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M12 4v10.5m0 0-4-4m4 4 4-4M4.5 16.5v1.75A1.75 1.75 0 0 0 6.25 20h11.5a1.75 1.75 0 0 0 1.75-1.75V16.5" />
            @break

        @case('printer')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M7 8.5V4h10v4.5M6.5 16.5H5a1.5 1.5 0 0 1-1.5-1.5v-4.5A2 2 0 0 1 5.5 8.5h13a2 2 0 0 1 2 2V15a1.5 1.5 0 0 1-1.5 1.5h-1.5" />
            <rect x="7" y="13.5" width="10" height="6.5" rx="1" fill="none" stroke="currentColor" stroke-width="1.9" />
            @break

        @case('x')
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
            @break

        @case('arrow-left')
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            @break

        @case('chevron-right')
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
            @break

        @case('credit-card')
            <rect x="3" y="5.5" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" d="M3 10h18" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M7 14.5h4" />
            @break

        @case('plus-circle')
            <circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 8.5v7M8.5 12h7" />
            @break

        @case('alert-circle')
            <circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 8v4.5" />
            <circle cx="12" cy="16" r="1" fill="currentColor" />
            @break

        @case('bar-chart')
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M5 19.5V13M10 19.5V7.5M15 19.5V11M20 19.5V4.5" />
            @break

        @case('panel-left')
            <rect x="3.5" y="4.5" width="17" height="15" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.9" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" d="M9.5 4.5v15" />
            @break

        @case('shield-check')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M12 3.25 4.75 6.25v5.5c0 4.55 3.08 8.38 7.25 9.5 4.17-1.12 7.25-4.95 7.25-9.5v-5.5L12 3.25Z" />
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m9 12.25 2 2 4-4.25" />
            @break

        @case('book-open')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M3.5 5.5A2.5 2.5 0 0 1 6 3h4.5c1 0 1.5.5 1.5 1.5V19c0-.8-.7-1.5-1.75-1.5H3.5v-12Zm17 0A2.5 2.5 0 0 0 18 3h-4.5c-1 0-1.5.5-1.5 1.5V19c0-.8.7-1.5 1.75-1.5h6.75v-12Z" />
            @break

        @case('pencil')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M16.86 3.49a2.1 2.1 0 0 1 2.97 2.97L7.5 18.79 3.5 20.5l1.71-4L16.86 3.49Z" />
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="m14.25 6.1 3.65 3.65" />
            @break

        @case('trash')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M4.5 7h15M9.5 7V4.75a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1V7m2.5 0-.85 11.7a1.5 1.5 0 0 1-1.5 1.3H8.35a1.5 1.5 0 0 1-1.5-1.3L6 7" />
            <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M10.25 11v5M13.75 11v5" />
            @break

        @case('check')
            <path fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" />
            @break

        @case('upload')
            <path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M12 15V4.5m0 0-4 4m4-4 4 4M4.5 16.5v1.75A1.75 1.75 0 0 0 6.25 20h11.5a1.75 1.75 0 0 0 1.75-1.75V16.5" />
            @break
    @endswitch
</svg>
