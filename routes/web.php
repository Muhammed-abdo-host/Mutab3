<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::post('register',[UserController::class,'register']);
Route::patch('tickets/{ticket}/status',[TicketController::class,'updateStatus'])->name('tickets.status.update');
Route::patch('tickets/{ticket}/assignee',[TicketController::class,'assign'])->name('tickets.assign');

require __DIR__.'/auth.php';



