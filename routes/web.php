<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'laravel' => app()->version(),
        'php' => PHP_VERSION,
    ]);
});
