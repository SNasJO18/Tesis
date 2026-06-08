<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

use App\Models\Patient;
use App\Observers\PatientObserver;

use App\Models\User;
use App\Observers\UserObserver;

use App\Models\DentalSurgery;
use App\Observers\DentalSurgeryObserver;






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
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super-admin') ? true : null;
        });

        Carbon::setLocale('es');

        Patient::observe(PatientObserver::class);
        User::observe(UserObserver::class);
 DentalSurgery::observe(DentalSurgeryObserver::class);
    }
}
