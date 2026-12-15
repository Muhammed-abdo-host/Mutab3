<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminDepartmentController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::post('register',[UserController::class,'register']);
Route::patch('tickets/{ticket}/status',[TicketController::class,'updateStatus'])->name('tickets.status.update');
Route::patch('tickets/{ticket}/assignee',[TicketController::class,'assign'])->name('tickets.assign');

Route::middleware('auth')->group(function(){
    Route::get('tickets',[TicketController::class,'index'])->name('tickets.index');
    Route::get('tickets/create',[TicketController::class,'create'])->name('tickets.create');

    Route::post('tickets',[TicketController::class,'store'])->name('tickets.store');
    Route::get('tickets/{ticket}/edit',[TicketController::class,'edit'])->name('tickets.edit');

    Route::patch('tickets/{ticket}',[TicketController::class,'update'])->name('tickets.update');
    Route::get('tickets/{ticket}',[TicketController::class,'show'])->name('tickets.show');
    Route::patch('tickets/{ticket}/assignee',[TicketController::class,'assign'])->name('tickets.assign');
    Route::patch('tickets/{ticket}/status',[TicketController::class,'updateStatus'])->name('tickets.status.update');
    Route::patch('tickets/{ticket}/priority',[TicketController::class,'updatePriority'])->name('tickets.priority.update');

    Route::post('tickets/{ticket}/comments',[TicketController::class,'store'])->name('tickets.comments.store');
    Route::post('tickets/{ticket}/attachments',[TicketController::class,'store'])->name('tickets.attachments.store');
    Route::get('/tickets/{ticket}/attachments/{attachment}',[AttachmentController::class, 'download'])->name('tickets.attachments.download');


    Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (){
        Route::get('/users',[AdminUserController::class,'index'])->name('user.index');
        Route::get('/users/create',[AdminUserController::class,'create'])->name('user.create');
        Route::post('/users',[AdminUserController::class,'store'])->name('user.store');
        Route::get('/users/{user}/edit',[AdminUserController::class,'edit'])->name('user.edit');
        Route::patch('/users/{user}',[AdminUserController::class,'update'])->name('user.update');

        Route::resource('departments', AdminDepartmentController::class)->except(['show', 'destroy'])->names('departments');
        Route::resource('categories', AdminCategoryController::class)->except(['show', 'destroy'])->names('categories');

    });


});

require __DIR__.'/auth.php';



