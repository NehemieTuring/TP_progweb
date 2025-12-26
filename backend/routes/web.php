<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return response()->json([
        'name' => 'Delivery API',
        'version' => '1.0.0',
        'description' => 'API de gestion des livraisons',
        'documentation' => url('/api/documentation'),
        'health' => url('/api/health'),
    ]);
});
