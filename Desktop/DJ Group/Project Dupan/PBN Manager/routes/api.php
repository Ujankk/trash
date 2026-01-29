<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/**
 * Create a new post
 * 
 * This endpoint allows you to create a new post via API. 
 * Requires API key authentication via X-API-KEY header.
 */
Route::post('/post', [App\Http\Controllers\Api\PostController::class, 'store']);