<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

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
        Paginator::useBootstrap();

        //ratelimited 
        RateLimiter::for('facebook_replies', function ($job) {
            $account = $account;

            $seconds = 1;
            if ($account->delay_between_replies) {
               $delay = $account->delay_between_replies_value;
                $unit = $account->delay_between_replies_selected;
                
                $seconds = match($unit) {
                    'minutes' => $delay * 60,
                    'hours' => $delay * 3600,
                    default => $delay,
                };
            }
            Log::info('get szaszas', ['all' => 'dezd']);

            return Limit::perSeconds($seconds, 1);
        });

    }
}
