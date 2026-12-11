<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'index'])->name('invitation');
Route::post('/rsvp', [InvitationController::class, 'storeRsvp'])->middleware('throttle:10,1')->name('rsvp.store');

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::put('/invitation/{event}', [EventController::class, 'update'])->name('events.update');
    Route::post('/invitation/{event}/program', [ProgramController::class, 'store'])->name('program.store');
    Route::put('/program/{item}', [ProgramController::class, 'update'])->name('program.update');
    Route::delete('/program/{item}', [ProgramController::class, 'destroy'])->name('program.destroy');

    Route::get('/guests/export', [GuestController::class, 'export'])->name('guests.export');
    Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
});
