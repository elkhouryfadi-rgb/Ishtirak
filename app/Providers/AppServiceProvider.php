<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserIsActive;
use App\Models\BillingPeriod;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Spatie\Permission\Middleware\RoleMiddleware;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Livewire::addPersistentMiddleware([EnsureUserIsActive::class, RoleMiddleware::class]);

        // The cycle chip in the top bar: the open period, else the latest billed one.
        View::composer('components.layouts.app', function ($view) {
            $open = BillingPeriod::open()->first();
            $period = $open ?? BillingPeriod::orderByDesc('period')->first();

            $view->with('cycle', $period ? [
                'period' => $period->period,
                'status' => $period->status === 'open' ? 'reading' : 'billed',
            ] : null);
        });
    }
}
