<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // Admin can manage any course; a normal user only their own.
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->role === 'admin'
                || $user->id === $course->user_id;
        });
    }
}