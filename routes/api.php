<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductsApiController;
use App\Models\Product;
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

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::post('products', [ProductsApiController::class, 'store']);     // Admin only
    Route::put('products/{product}', [ProductsApiController::class, 'update']);
    Route::delete('products/{product}', [ProductsApiController::class, 'destroy']);
    Route::get('products', [ProductsApiController::class, 'index']);
    Route::get('products/{product}', [ProductsApiController::class, 'show']);
    Route::post('products/{product}/purchase', [ProductsApiController::class, 'purchase']);
});
