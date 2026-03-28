<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function () {
        return response()->json(auth()->user());
    });

    // API endpoints for AJAX calls
    Route::get('/search', [\App\Http\Controllers\DashboardController::class, 'search']);
    Route::get('/activities/feed', [\App\Http\Controllers\ActivityController::class, 'feed']);
    Route::get('/tasks/calendar', [\App\Http\Controllers\TaskController::class, 'calendarEvents']);
});