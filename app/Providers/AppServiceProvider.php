<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Blade::if('permission', function (string $slug): bool {
            return auth()->check() && auth()->user()->hasPermission($slug);
        });

        Blade::if('canPermission', function (string $slug): bool {
            return auth()->check() && auth()->user()->hasPermission($slug);
        });

        Blade::if('anypermission', function (array $slugs): bool {
            return auth()->check() && auth()->user()->hasAnyPermission($slugs);
        });
    }
}
