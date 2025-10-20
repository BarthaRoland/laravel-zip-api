<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\MegyeController;
use App\Http\Controllers\Api\IranyitoszamController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Publikus végpontok
Route::get('/megyek', [MegyeController::class, 'index']);
Route::get('/megyek/{id}', [MegyeController::class, 'show']);

Route::get('/iranyitoszamok', [IranyitoszamController::class, 'index']);
Route::get('/iranyitoszamok/{id}', [IranyitoszamController::class, 'show']);

// Hitelesítés után elérhetők
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/megyek', [MegyeController::class, 'store']);
    Route::put('/megyek/{id}', [MegyeController::class, 'update']);
    Route::delete('/megyek/{id}', [MegyeController::class, 'destroy']);

    Route::post('/iranyitoszamok', [IranyitoszamController::class, 'store']);
    Route::put('/iranyitoszamok/{id}', [IranyitoszamController::class, 'update']);
    Route::delete('/iranyitoszamok/{id}', [IranyitoszamController::class, 'destroy']);
});