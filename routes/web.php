<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminDepartmentController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MonthlyReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamReportController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'active'])
    ->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
    Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    Route::patch('/tickets/{ticket}/assignee', [TicketController::class, 'assign'])
        ->name('tickets.assign');
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->name('tickets.status.update');
    Route::patch('/tickets/{ticket}/priority', [TicketController::class, 'updatePriority'])
        ->name('tickets.priority.update');

    Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store'])
        ->name('tickets.comments.store');
    Route::post('/tickets/{ticket}/attachments', [AttachmentController::class, 'store'])
        ->name('tickets.attachments.store');
    Route::get('/tickets/{ticket}/attachments/{attachment}', [AttachmentController::class, 'download'])
        ->name('tickets.attachments.download');

    Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

    Route::get('/reports/team', TeamReportController::class)
        ->name('reports.team');

    Route::get('/reports/monthly', MonthlyReportController::class)
        ->name('reports.monthly');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

        Route::resource('departments', AdminDepartmentController::class)
            ->except(['show', 'destroy']);
        Route::resource('categories', AdminCategoryController::class)
            ->except(['show', 'destroy']);
    });
});

require __DIR__.'/auth.php';
