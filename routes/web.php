<?php

use Illuminate\Support\Facades\Route;

Route::view('/',          'landing');
Route::view('/autoflow',  'autoflow');
Route::view('/estimator', 'estimator');
