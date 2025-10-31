<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\CategoriaController;

// Rotas para Produtos
Route::get('/produtos', [ProdutoController::class, 'index']);

// Rotas para Categorias
Route::get('/categorias', [CategoriaController::class, 'index']);



Route::post('/produtos', [ProdutoController::class, 'store']);
Route::post('/categorias', [CategoriaController::class, 'store']);

