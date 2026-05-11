<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $path = realpath(base_path('../mutasim/autoflow_v2.html'));
    abort_unless($path && is_file($path), 404, 'autoflow_v2.html not found');
    return response()->file($path);
});
