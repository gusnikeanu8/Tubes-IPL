<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', $appName ?? config('app.name'))</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="guest-shell">
            <div class="guest-backdrop" aria-hidden="true">
                <div class="guest-decor-top-left"></div>
                <div class="guest-decor-bottom-right">
                    <div class="guest-decor-bottom-right-inner"></div>
                </div>
            </div>

            <x-guest-header :brand-name="$appName ?? config('app.name')" />

            <main class="guest-main">
                <div class="container">
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
