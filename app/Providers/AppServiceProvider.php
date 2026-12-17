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
        // Hanya admin yang boleh menambah, mengubah, dan menghapus province
        Gate::define('manage-provinces', fn (User $user) => $user->isAdmin());
    }
}