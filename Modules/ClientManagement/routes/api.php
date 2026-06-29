<?php

use Illuminate\Support\Facades\Route;
use Modules\ClientManagement\app\Http\Controllers\ClientController;

Route::prefix('api/clientmanagement')->middleware('api')->group(function () {
    Route::get('/clients', [ClientController::class, 'index']);
    Route::post('/clients', [ClientController::class, 'store']);
    Route::put('/clients/{id}', [ClientController::class, 'update']);
    Route::delete('/clients/{id}', [ClientController::class, 'destroy']);
    Route::get('/clients/search/{phone}', [ClientController::class, 'searchByPhone']);
});
