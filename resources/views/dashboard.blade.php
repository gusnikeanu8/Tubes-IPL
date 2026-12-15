@if (($roleLabel ?? '') === 'Divisi Keuangan')
    @include('keuangan.dashboard', ['namaPetugas' => $name ?? 'Petugas Keuangan'])
@elseif (($roleLabel ?? '') === 'Pensiunan')
    @include('pensiunan.dashboard', ['namaPensiunan' => $name ?? 'Bambang Wijaya'])
@elseif (($roleLabel ?? '') === 'Pensiunan')
    @include('pensiunan.dashboard', ['namaPensiunan' => $name ?? 'Peserta Pensiunan'])
@elseif (($roleLabel ?? '') === 'HRD')
    @include('hrd.dashboard', ['namaHrd' => $name ?? 'Bunga Cempaka'])
@else
    @php
        $appName = 'JM RetirePlan';
    @endphp

    <!DOCTYPE html>
    <html lang="id">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Dashboard {{ $roleLabel }} - {{ $appName }}</title>

            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        </head>
        <body>
            <div class="guest-shell">
                <x-guest-header :brand-name="$appName" :note="'Login sebagai ' . $roleLabel" />

                <main class="guest-main">
                    <div class="container">
                        <div class="card login-card mx-auto p-4 p-sm-5">
                            <h1 class="login-title mb-2">Selamat datang, {{ $name }}</h1>
                            <p class="login-subtitle mb-4">Anda masuk pada dashboard <strong>{{ $roleLabel }}</strong>.</p>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-button type="submit" variant="outline">
                                    Keluar
                                </x-button>
                            </form>
                        </div>
                    </div>
                </main>
            </div>
        </body>
    </html>
@endif
