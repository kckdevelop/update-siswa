<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\StudentProxyController;

Route::get('/', function () {
    return view('welcome');
});

// Debug route - cek versi deployment dan koneksi ke SmartSchool API
Route::get('/debug-info', function () {
    $apiUrl = rtrim(config('services.smartschool.api_url', 'https://smartschoolv3-rev4-s1um9n.siswamusaba.my.id'), '/') . '/api';
    $canConnect = false;
    $apiStatus  = 'unknown';

    try {
        $resp      = Http::timeout(5)->get($apiUrl . '/check');
        $canConnect = true;
        $apiStatus  = $resp->status();
    } catch (\Exception $e) {
        $apiStatus = $e->getMessage();
    }

    return response()->json([
        'build'       => '2026-07-27 Direct-API v2.0',
        'php_version' => PHP_VERSION,
        'app_env'     => app()->environment(),
        'app_url'     => config('app.url'),
        'guzzle'      => class_exists(\GuzzleHttp\Client::class) ? 'OK' : 'MISSING',
        'api_url'     => $apiUrl,
        'api_connect' => $canConnect,
        'api_status'  => $apiStatus,
    ]);
});

// Proxy routes (backup - utama sekarang via direct browser API call)
Route::prefix('api-proxy')->group(function () {
    Route::post('/login', [StudentProxyController::class, 'login']);
    Route::get('/siswa/profil', [StudentProxyController::class, 'getProfile']);
    Route::post('/siswa/profil', [StudentProxyController::class, 'updateProfile']);
    Route::post('/siswa/foto', [StudentProxyController::class, 'uploadPhoto']);
});
