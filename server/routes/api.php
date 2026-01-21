<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\MovieCategoryController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Movies (Public Read)
Route::get('/movies', [MovieController::class, 'index']);
Route::get('/movies/{id}', [MovieController::class, 'show']);

// Categories (Public Read)
Route::get('/categories', [MovieCategoryController::class, 'index']);
Route::get('/categories/{id}', [MovieCategoryController::class, 'show']);


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (USER & ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // 🔹 CURRENT LOGIN USER (PROFILE)
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Users 
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'is_admin'])->group(function () {

    // Movies (Admin CRUD)
    Route::post('/movies', [MovieController::class, 'store']);
    Route::put('/movies/{id}', [MovieController::class, 'update']);
    Route::delete('/movies/{id}', [MovieController::class, 'destroy']);

    // Categories (Admin CRUD)
    Route::post('/categories', [MovieCategoryController::class, 'store']);
    Route::put('/categories/{id}', [MovieCategoryController::class, 'update']);
    Route::delete('/categories/{id}', [MovieCategoryController::class, 'destroy']);
});

// user

    
// API resource

