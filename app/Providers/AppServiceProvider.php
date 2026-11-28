<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        $this->configureRateLimits();
    }

    /**
     * Request limits (used in routes/web.php as ->middleware('throttle:<name>')).
     *
     *  login: at most 5 login tries per minute for the same email/phone from the same device,
     *         so the 6th try inside one minute is blocked (even with the right password).
     *         Also at most 20 per minute from one IP address in total, so someone cannot
     *         get around it by trying many different emails.
     *
     *  sync:  at most 60 sync requests per minute per logged-in user (per IP if not logged in).
     *         For the phone sync endpoints: add ->middleware('throttle:sync') to them.
     */
    private function configureRateLimits(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $login = mb_strtolower(trim((string) $request->input('login')));

            $tooMany = function (Request $request, array $headers) {
                $seconds = (int) ($headers['Retry-After'] ?? 60);

                return back()
                    ->withInput($request->only('login', 'remember'))
                    ->withErrors(['login' => "Too many login attempts. Please try again in {$seconds} seconds."])
                    ->withHeaders($headers);
            };

            return [
                Limit::perMinute(5)->by('login|'.$login.'|'.$request->ip())->response($tooMany),
                Limit::perMinute(20)->by('login-ip|'.$request->ip())->response($tooMany),
            ];
        });

        RateLimiter::for('sync', function (Request $request) {
            return Limit::perMinute(60)
                ->by('sync|'.($request->user()?->id ?: $request->ip()))
                ->response(fn (Request $request, array $headers) => response()->json([
                    'message' => 'Too many sync requests. Please wait and try again.',
                    'retry_after' => (int) ($headers['Retry-After'] ?? 60),
                ], 429, $headers));
        });
    }
}
