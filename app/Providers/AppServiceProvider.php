<?php

namespace App\Providers;

use App\Contracts\DigitalSigner;
use App\Contracts\PasswordHasher;
use App\Services\LaravelPasswordHasher;
use App\Services\OpenSslDigitalSigner;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PasswordHasher::class, LaravelPasswordHasher::class);
        $this->app->bind(DigitalSigner::class, OpenSslDigitalSigner::class);
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $user = auth()->user();

            $permissions = $user
                ? $user->roles()->with('permissions')->get()
                    ->pluck('permissions')
                    ->flatten()
                    ->pluck('name')
                    ->unique()
                : collect();

            $view->with('navPermissions', $permissions);
        });
    }
}
