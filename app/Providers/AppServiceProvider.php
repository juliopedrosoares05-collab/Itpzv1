<?php

namespace App\Providers;

use App\Acessos\Sms\LogSmsProvider;
use App\Acessos\Sms\SmsProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsProvider::class, LogSmsProvider::class);
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.tema');
        Paginator::defaultSimpleView('vendor.pagination.simples');

        if (! $this->app->runningInConsole()) {
            $root = request()->getSchemeAndHttpHost().request()->getBaseUrl();
            \Illuminate\Support\Facades\URL::forceRootUrl($root);
            \Illuminate\Support\Facades\URL::forceScheme(request()->getScheme());
        }
        RateLimiter::for('login', function (Request $request) {
            $utilizador = (string) $request->string('utilizador');

            return [
                Limit::perMinute(5)->by($utilizador.$request->ip()),
                Limit::perMinute(15)->by($request->ip()),
            ];
        });

        RateLimiter::for('two-factor', function (Request $request) {
            $id = (string) $request->session()->get('2fa:user_id', 'guest');

            return [Limit::perMinute(10)->by($id.$request->ip())];
        });
    }
}
