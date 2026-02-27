<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// When the pump POSTs to /api/payments, run the 'store' method
Route::post('/payments', [PaymentController::class, 'store']);

// When the pump GETs /api/payments/{id}, run the 'show' method
Route::get('/payments/{transactionId}', [PaymentController::class, 'show']);
