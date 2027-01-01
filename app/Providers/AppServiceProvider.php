<?php

namespace App\Providers;

use App\Models\User;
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
        // Gates: each one answers "is this user allowed to do this?" with true or false
        Gate::define('book-treks', fn (User $user) => $user->role === 'traveller');
        Gate::define('manage-treks', fn (User $user) => $user->role === 'agency');
        Gate::define('manage-users', fn (User $user) => $user->role === 'admin');
        Gate::define('manage-regions', fn (User $user) => $user->role === 'admin');
    }
}
