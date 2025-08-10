<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Contracts\Factory as SocialiteFactory;
use App\Socialite\Fayda\Provider as FaydaProvider;

class FaydaServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->app->make(SocialiteFactory::class)->extend('fayda', function ($app) {
            $config = $app['config']['services.fayda'];

            return new FaydaProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect']
            );
        });
    }
}
