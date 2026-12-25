<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    { 
        Gate::define('manage-provinces', fn (User $user) => $user->isAdmin());
        Gate::define('manage-regions', fn (User $user) => $user->isAdmin() || $user->isOperator());
        Gate::define('restore-regions', fn (User $user) => $user->isAdmin());
    }
}