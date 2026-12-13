@props([
    'date' => null,
])

@php
    $formatted = '-';
    if (filled($date)) {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        try {
            $dt = new \DateTimeImmutable((string) $date);
            $monthName = $months[(int) $dt->format('n')] ?? $dt->format('M');
            $formatted = $dt->format('d') . ' ' . $monthName . ' ' . $dt->format('Y');
        } catch (\Throwable) {
            $formatted = (string) $date;
        }
    }
@endphp

{{ $formatted }}
