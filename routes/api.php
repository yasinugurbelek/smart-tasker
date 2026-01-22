<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

Route::prefix('v1')->group(function () {
    Route::apiResource('tasks', TaskController::class);
    Route::post('tasks/{task}/run', [TaskController::class, 'run']);
});
