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
        RateLimiter::for('login', function (Request $request): array {
            $client = $this->clientAddress($request);
            $email = $request->input('email');
            $account = is_string($email) ? mb_strtolower(trim($email)) : '';

            return [
                Limit::perMinute(30)->by('client:'.$client),
                Limit::perMinute(5)->by('account:'.hash('sha256', $client.'|'.$account)),
            ];
        });

        RateLimiter::for('registration', fn (Request $request) => Limit::perMinute(10)
            ->by($this->clientAddress($request)));
    }

    private function clientAddress(Request $request): string
    {
        // Only the trusted Railway edge supplies the original client address.
        $address = $request->header('X-Real-IP');
        if (config('trustedproxy.proxies') === 'REMOTE_ADDR' && $request->isFromTrustedProxy()
            && filter_var($address, FILTER_VALIDATE_IP)) {
            return $address;
        }

        return $request->ip() ?? 'unknown';
    }
}
