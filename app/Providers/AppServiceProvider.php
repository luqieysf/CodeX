<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Loading related records one at a time is an error while developing.
        Model::preventLazyLoading(! $this->app->isProduction());

        // Five tries a minute for one account, and thirty from one address.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('account:'.mb_strtolower((string) $request->string('handle')).'|'.$request->ip()),
            Limit::perMinute(30)->by('address:'.$request->ip()),
        ]);

        // Stops someone from guessing invite codes.
        RateLimiter::for('invite', fn (Request $request) => Limit::perMinute(5)->by('invite:'.$request->user()->id));
    }
}
