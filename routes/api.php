<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use Illuminate\Foundation\Auth\User;
use App\Http\Controllers\FavoriteController;

Route::post('/register',[UserController::class,'register']);
Route::post('/login',[UserController::class,'login']);
Route::post('/logout',[UserController::class,'logout'])->middleware('auth:sanctum');
Route::post('/verify-otp',[UserController::class,'verifyOtp'])->middleware('throttle:5,1');
Route::post('/forgot-password', [UserController::class, 'forgotPassword'])->middleware('throttle:5,1');
Route::post('/reset-password',  [UserController::class, 'resetPassword'])->middleware('throttle:5,1');



Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);

    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{book}', [BookController::class, 'update']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::patch('/orders/{order}/payment-status', [OrderController::class, 'updatePaymentStatus']);

    Route::patch('/orders/{order}/books/{book}/return', [OrderController::class, 'returnBook']);
    Route::delete('/books/{book}', [BookController::class, 'destroy']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
    Route::get('/GetUsers',[UserController::class,'GetUsers']);

    Route::get('/stats', [DashboardController::class, 'stats']);
    Route::get('/reports', [DashboardController::class, 'reports']);


});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{categoryId}/books', [BookController::class, 'getByCategory']);
    Route::get('/books', [BookController::class, 'index']);

    Route::get('/categories/search', [CategoryController::class, 'search']);
    Route::get('/books/search', [BookController::class, 'search']);

    Route::get('/books/{id}', [BookController::class, 'show']);

    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/my-orders', [OrderController::class, 'myOrders']);
    Route::get('/my-returned-books', [OrderController::class, 'returnedBooks']);
    Route::get('/GetUser',[UserController::class,'GetUser']);

    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/{book}', [FavoriteController::class, 'toggle']);

});



