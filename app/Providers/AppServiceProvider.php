<?php

namespace App\Providers;

use App\Models\Trek;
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
        // An agency can only change its own treks
        Gate::define('change-trek', fn (User $user, Trek $trek) => $user->role === 'agency' && $user->id === $trek->user_id);
        Gate::define('manage-users', fn (User $user) => $user->role === 'admin');
        Gate::define('manage-regions', fn (User $user) => $user->role === 'admin');
    }
}
