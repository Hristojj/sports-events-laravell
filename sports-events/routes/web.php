<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\SportController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\EventController;

Route::get('/', [PublicEventController::class, 'index'])->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        Route::resource('sports', SportController::class)->except('show');

        Route::resource('organizers', OrganizerController::class)->except('show');

        Route::resource('events', EventController::class)->except('show');
    });

require __DIR__.'/auth.php';
