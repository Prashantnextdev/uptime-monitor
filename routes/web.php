<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/clients', [ApiController::class, 'clients']);
Route::get('/api/websites', [ApiController::class, 'websites']);
Route::post('/api/clients', [ApiController::class, 'createClient']);
Route::post('/api/websites', [ApiController::class, 'createWebsite']);
Route::get('/api/clients-with-websites', [ApiController::class, 'clientsWithWebsites']);
