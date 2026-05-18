<?php

use App\Http\Controllers\AutoflowChatController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\EstimatorChatController;
use App\Http\Controllers\WorkflowController;
use Illuminate\Support\Facades\Route;

Route::prefix('autoflow')->group(function () {
    Route::get('workflows/by-name/{name}', [WorkflowController::class, 'showByName']);
    Route::apiResource('workflows', WorkflowController::class);
    Route::post('chat', AutoflowChatController::class);
});

Route::prefix('estimator')->group(function () {
    Route::post('chat',     EstimatorChatController::class);
    Route::post('compute', [EstimateController::class, 'compute']);
    Route::post('pdf',     [EstimateController::class, 'pdf']);
    Route::apiResource('estimates', EstimateController::class)->only(['index', 'store', 'show', 'destroy']);
});
