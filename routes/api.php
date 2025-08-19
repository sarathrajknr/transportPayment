<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VehicleLocationApiController;
use App\Http\Controllers\Admin\PaymentController;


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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/traccar-location', [VehicleLocationApiController::class, 'traccar']);
Route::get('/vehicle-locations', [VehicleLocationApiController::class, 'latest']);

// Razorpay webhook endpoint
Route::post('/razorpay/webhook', [App\Http\Controllers\Admin\PaymentController::class, 'handle']);