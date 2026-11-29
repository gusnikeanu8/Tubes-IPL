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
    @endswitch
</svg>
