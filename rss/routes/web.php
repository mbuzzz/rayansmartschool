<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/departments', \App\Livewire\Departments\Index::class)->name('departments.index');

    Route::prefix('settings')->group(function () {
        Route::get('/', \App\Livewire\Settings\Index::class)->name('settings.index');
        Route::get('/types', \App\Livewire\Settings\Types::class)->name('settings.types.index');
        Route::get('/levels', \App\Livewire\Settings\Levels::class)->name('settings.levels.index');
        Route::get('/grading', \App\Livewire\Settings\Grading::class)->name('settings.grading.index');
    });
});
