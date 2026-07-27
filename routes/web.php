<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentProxyController;

Route::get('/', function () {
    return view('welcome');
});

// Proxy routes for SmartSchool v3 API integration
Route::prefix('api-proxy')->group(function () {
    Route::post('/login', [StudentProxyController::class, 'login']);
    Route::get('/siswa/profil', [StudentProxyController::class, 'getProfile']);
    Route::post('/siswa/profil', [StudentProxyController::class, 'updateProfile']);
    Route::post('/siswa/foto', [StudentProxyController::class, 'uploadPhoto']);
});
