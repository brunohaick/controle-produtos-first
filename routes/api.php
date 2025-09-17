<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProdutoController;

// Rotas de autenticação (públicas)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {
    // Rotas específicas devem vir ANTES da rota apiResource
    Route::get('/produtos/search', [ProdutoController::class, 'search']);
    Route::get('/produtos/filter/price', [ProdutoController::class, 'filterByPrice']);
    Route::get('/produtos/filter/stock', [ProdutoController::class, 'filterByStock']);
    
    // CRUD básico de produtos
    Route::apiResource('produtos', ProdutoController::class);
});

// Rota de teste (pública)
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API funcionando corretamente',
        'data' => [
            'version' => '1.0.0',
            'timestamp' => now()->toISOString()
        ]
    ]);
});