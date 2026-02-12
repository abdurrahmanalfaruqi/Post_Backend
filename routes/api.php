<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\SaleController;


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
Route::post('/register', [AuthController::class, 'register']);
// ->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login']);
// ->middleware('throttle:5,1');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
// ->middleware('throttle:5,1');
Route::post('purchases', [PurchaseController::class, 'store']);
Route::get('/purchases', [PurchaseController::class, 'index']);
Route::delete('/purchases/{id}', [PurchaseController::class, 'destroy']);
Route::get('/purchases/{id}', [PurchaseController::class, 'show']);

Route::post('sales', [SaleController::class, 'store']);
Route::get('/sales', [SaleController::class, 'index']);
Route::get('/sales/{id}', [SaleController::class, 'show']);
Route::delete('/sales/{id}', [SaleController::class, 'destroy']);


Route::middleware('auth:sanctum')->group(function () {
Route::apiResource('products', ProductController::class); });
Route::apiResource('suppliers', SupplierController::class);
Route::patch('products/{id}/stock', [ProductController::class, 'updateStock']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
