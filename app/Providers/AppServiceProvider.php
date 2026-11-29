<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::define('review-accounts', function (User $user): bool {
            return $user->role === 'admin' && $user->approval_status === 'approved';
        });
    }
}
