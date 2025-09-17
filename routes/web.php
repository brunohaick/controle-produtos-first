<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UserController;

Route::get('/', function() {
    if (Auth::check()) {
        return redirect(route('produtos.index'));
    }
    return redirect(route('login'));
});

Route::get('login', [UserController::class, 'login'])->name('login');
Route::post('login', [UserController::class, 'authenticate'])->name('user.authenticate');
Route::get('logout', [UserController::class, 'logout'])->name('logout');

// Produtos - Protegidas por autenticação
Route::middleware('auth')->prefix('products')->group(function () {
    // Rotas específicas devem vir ANTES das rotas com parâmetros
    Route::get('/', [ProdutoController::class, 'index'])->name('produtos.index');
    Route::get('/create', [ProdutoController::class, 'create'])->name('produtos.create');
    Route::post('/', [ProdutoController::class, 'store'])->name('produtos.store');
    Route::get('/data', [ProdutoController::class, 'getProductsDataTable'])->name('produtos.data');
    
    // Rotas com parâmetros vêm por último
    Route::get('/view/{produtos}', [ProdutoController::class, 'show'])->name('produtos.show');
    Route::get('/edit/{produtos}', [ProdutoController::class, 'edit'])->name('produtos.edit');
    Route::put('/update/{produtos}', [ProdutoController::class, 'update'])->name('produtos.update');
    Route::delete('/delete/{produtos}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');
    Route::post('/delete/{produtos}', [ProdutoController::class, 'destroy'])->name('produtos.destroy.post');
});


