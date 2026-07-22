<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HedgehogController;
use App\Http\Controllers\SpeciesController;

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/species', [SpeciesController::class, 'index']);


    Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('hedgehogs', HedgehogController::class);

    Route::post('/species', [SpeciesController::class, 'store']);
    Route::put('/species/{id}', [SpeciesController::class, 'update']);
    Route::delete('/species/{id}', [SpeciesController::class, 'destroy']);
});