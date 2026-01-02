<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Sidebar\SidebarMenu;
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

        Gate::before(function (User $user, $ability) {
            if ($user->hasRole('Super Admin')) {
                return true;
            }
        });

        view()->composer('*', function ($view) {
            $view->with('sidebarMenu', app(SidebarMenu::class)->items());
        });
    }
}
