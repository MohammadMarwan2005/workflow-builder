<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\WorkflowController;
use Illuminate\Support\Facades\Route;

Route::get('workflows/by-name/{name}', [WorkflowController::class, 'showByName']);
Route::apiResource('workflows', WorkflowController::class);
Route::post('chat', ChatController::class);
