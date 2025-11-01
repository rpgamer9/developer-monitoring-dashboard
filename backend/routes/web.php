<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Developer Monitoring API is running',
        'version' => '1.0.0',
        'timestamp' => now()->toISOString(),
        'status' => 'success'
    ]);
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString(),
        'api' => 'working'
    ]);
});