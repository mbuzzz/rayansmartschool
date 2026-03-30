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
        Route::get('/', [\App\Http\Controllers\Settings\SettingsController::class, 'index'])->name('settings.index');
        Route::post('/', [\App\Http\Controllers\Settings\SettingsController::class, 'store'])->name('settings.store');

        Route::get('/types', [\App\Http\Controllers\Settings\SchoolTypeController::class, 'index'])->name('settings.types.index');
        Route::post('/types', [\App\Http\Controllers\Settings\SchoolTypeController::class, 'store'])->name('settings.types.store');

        Route::get('/levels', [\App\Http\Controllers\Settings\AcademicLevelController::class, 'index'])->name('settings.levels.index');
        Route::post('/levels', [\App\Http\Controllers\Settings\AcademicLevelController::class, 'store'])->name('settings.levels.store');

        Route::get('/grading', [\App\Http\Controllers\Settings\GradingSystemController::class, 'index'])->name('settings.grading.index');
        Route::post('/grading', [\App\Http\Controllers\Settings\GradingSystemController::class, 'store'])->name('settings.grading.store');
    });
});
