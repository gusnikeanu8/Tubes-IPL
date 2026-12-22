<?php

namespace App\Providers;

use App\Models\RekapPencairan;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $identity = Str::lower((string) $request->input('login'));
            $key = Str::transliterate($identity.'|'.$request->ip());

            return Limit::perMinute(5)
                ->by($key)
                ->response(function (Request $request, array $headers) {
                    $retryAfter = max(1, (int) ceil(((int) ($headers['Retry-After'] ?? 60)) / 60));
                    $response = redirect()
                        ->route('login')
                        ->withInput($request->only('login'))
                        ->withErrors([
                            'login' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$retryAfter} menit.",
                        ]);

                    $response->headers->add($headers);

                    return $response;
                });
        });

        View::composer('keuangan.partials.sidebar', function (BladeView $view): void {
            if (! auth()->check() || auth()->user()?->role !== 'keuangan') {
                return;
            }

            if ($view->offsetExists('pendingBadge')) {
                return;
            }

            $pendingBadge = Schema::hasTable('rekap_pencairan')
                ? RekapPencairan::query()
                    ->where('status', RekapPencairan::STATUS_DISETUJUI)
                    ->count()
                : 0;

            $view->with('pendingBadge', $pendingBadge);
        });
    }
}
