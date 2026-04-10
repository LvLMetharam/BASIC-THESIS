<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Donation;
use App\Observers\DonationObserver;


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
    Donation::observe(DonationObserver::class);
}


    
}
