<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 👇 AGREGA ESTO 👇
        Gate::define('admin', function (User $user) {
            return $user->hasRole('admin');
        });
    }
}
