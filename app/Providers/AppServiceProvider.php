<?php

namespace App\Providers;

use App\Services\Petstore\PetstoreClient;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PetstoreClient::class, function ($app) {
            $config = $app['config']->get('services.petstore');

            return new PetstoreClient(
                http: $app->make(HttpFactory::class),
                baseUrl: rtrim((string) $config['base_url'], '/'),
                timeout: (int) $config['timeout'],
                apiKey: $config['api_key'] ?? null,
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
