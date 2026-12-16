<?php

namespace App\Providers;

use App\Models\Attachment;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use App\Observers\AuditObserver;
use App\Policies\AuditLogPolicy;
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
        Gate::policy(AuditLog::class, AuditLogPolicy::class);
        Ticket::observe(AuditObserver::class);
        Comment::observe(AuditObserver::class);
        Attachment::observe(AuditObserver::class);
        Category::observe(AuditObserver::class);
        Department::observe(AuditObserver::class);
        User::observe(AuditObserver::class);
    }
}
