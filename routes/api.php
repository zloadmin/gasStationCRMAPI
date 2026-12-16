<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FiscalizationController;
use App\Http\Controllers\Api\FuelArrivalController;
use App\Http\Controllers\Api\SelfCollectionController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\ProfitController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->group(function () {
    Route::get('self-collections/dashboard', [SelfCollectionController::class, 'dashboard']);
    Route::apiResource('fiscalizations', FiscalizationController::class);
    Route::apiResource('fuel-arrivals', FuelArrivalController::class);
    Route::apiResource('self-collections', SelfCollectionController::class);

    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/payment-types', [TransactionController::class, 'paymentTypes']);
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/profit', [ProfitController::class, 'index']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/balances', [BalanceController::class, 'index']);

});



Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
