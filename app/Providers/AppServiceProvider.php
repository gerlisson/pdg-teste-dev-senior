<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Alerts\Adapters\{
    AlertAdapterInterface,
    EmailAdapter,
    SmsAdapter,
    SatelliteAdapter
};
use App\Services\AlertDispatchService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void 
    {
        // registry de adapters padrão
        $this->app->bind('alert.adapters', function () {
            return [
                'email' => new EmailAdapter(),
                'sms' => new SmsAdapter(),
                'satellite' => new SatelliteAdapter(),
            ];
        });

        // vincula o serviço principal com os adapters
        $this->app->bind(AlertDispatchService::class, function ($app) {
            return new AlertDispatchService($app['alert.adapters']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
