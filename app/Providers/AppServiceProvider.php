<?php

namespace App\Providers;

use App\Models\Ticket;
use App\Policies\TicketPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\Attachment;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Department;
use App\Models\User;
use App\Observers\AuditObserver;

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
    Ticket::observe(AuditObserver::class);
    Comment::observe(AuditObserver::class);
    Attachment::observe(AuditObserver::class);
    Category::observe(AuditObserver::class);
    Department::observe(AuditObserver::class);
    User::observe(AuditObserver::class);
}
}
