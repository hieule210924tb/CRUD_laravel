<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFour();

        Gate::define('principal-only', fn (User $user) => $user->isPrincipal());
        Gate::define('view-users', fn (User $user) => $user->isPrincipal());
        Gate::define('view-pending-users', fn (User $user) => $user->isPrincipal());
        Gate::define('manage-classrooms', fn (User $user) => $user->isPrincipal());
        Gate::define('view-school', fn (User $user) => $user->isPrincipal() || $user->isTeacher());
        Gate::define('view-lessons', fn (User $user) => $user->isTeacher());
    }
}
