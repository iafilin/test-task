<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ActivityController;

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

// Auth routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);



// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // User routes
    Route::apiResource('users', UserController::class);
    Route::get('users/{id}/posts', [UserController::class, 'posts']);
    Route::get('users/{id}/comments', [UserController::class, 'comments']);

    // Post routes
    Route::apiResource('posts', PostController::class);
    Route::get('posts/{id}/comments', [PostController::class, 'comments']);

    // Comment routes
    Route::apiResource('comments', CommentController::class);

    // Activity routes
    Route::get('activities', [ActivityController::class, 'index']);
    Route::get('activities/{id}', [ActivityController::class, 'show']);
    Route::get('activities/user/{userId}', [ActivityController::class, 'userActivities']);

});  