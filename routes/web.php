<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ReminderController;
use App\Http\Controllers\Admin\RsvpController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'index'])->name('invitation');
Route::post('/rsvp', [InvitationController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('rsvp.store');
Route::get('/unsubscribe/{guest:token}', [InvitationController::class, 'unsubscribe'])
    ->middleware('signed')
    ->name('unsubscribe');

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');

    Route::post('/events/{event}/program', [ProgramController::class, 'store'])->name('program.store');
    Route::put('/program/{program}', [ProgramController::class, 'update'])->name('program.update');
    Route::delete('/program/{program}', [ProgramController::class, 'destroy'])->name('program.destroy');

    Route::post('/events/{event}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    Route::post('/events/{event}/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
    Route::post('/guests/{guest}/send', [GuestController::class, 'send'])->name('guests.send');
    Route::post('/events/{event}/guests/send-pending', [GuestController::class, 'sendPending'])->name('guests.send-pending');

    Route::put('/rsvps/{rsvp}', [RsvpController::class, 'update'])->name('rsvps.update');
    Route::delete('/rsvps/{rsvp}', [RsvpController::class, 'destroy'])->name('rsvps.destroy');
    Route::get('/events/{event}/rsvps/export', [RsvpController::class, 'export'])->name('rsvps.export');

    Route::post('/events/{event}/reminders', [ReminderController::class, 'store'])->name('reminders.store');
    Route::put('/reminders/{reminder}', [ReminderController::class, 'update'])->name('reminders.update');
    Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');
});
