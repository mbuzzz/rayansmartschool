<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('subjects', [\App\Http\Controllers\Api\V1\SubjectController::class, 'index']);
    Route::post('subjects', [\App\Http\Controllers\Api\V1\SubjectController::class, 'store']);

    Route::get('schedules', [\App\Http\Controllers\Api\V1\ScheduleController::class, 'index']);
    Route::post('schedules', [\App\Http\Controllers\Api\V1\ScheduleController::class, 'store']);
    Route::post('schedules/{schedule}/publish', [\App\Http\Controllers\Api\V1\ScheduleController::class, 'publish']);
});

