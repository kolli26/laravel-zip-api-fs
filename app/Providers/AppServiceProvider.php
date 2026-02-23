<?php

namespace App\Providers;

use App\Models\City;
use App\Models\County;
use App\Models\ZipCode;
use App\Policies\CityPolicy;
use App\Policies\CountyPolicy;
use App\Policies\ZipCodePolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(City::class, CityPolicy::class);
        Gate::policy(County::class, CountyPolicy::class);
        Gate::policy(ZipCode::class, ZipCodePolicy::class);
    }
}
