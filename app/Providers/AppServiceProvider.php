<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\settings;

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
        if (!app()->runningInConsole()) {
            $setting = settings::firstOr(function () {
                return settings::create([
                    "name" => "name-project",
                    "description" => "project-description"
                ]);
            });
            view()->share("setting", $setting);
        }
    }
}
