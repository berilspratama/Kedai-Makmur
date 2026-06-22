<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerMenuController;
use App\Http\Controllers\ReportController;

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

Route::middleware(['auth'])->group(function () {
    Route::get('/', [Controller::class, 'dashboard']);
    Route::get('/order', [OrderController::class, 'index']);
    Route::patch('/order/proses/{id}', [OrderController::class, 'accPay']);
    Route::patch('/order/done/{id}', [OrderController::class, 'done']);

    Route::post('/logout', [Controller::class, 'logout']);

    Route::get('/menu', [MenuController::class, 'index']);
    Route::post('/menu', [MenuController::class, 'store']);
    Route::patch('/menu/update', [MenuController::class, 'update']);
    Route::patch('/menu/update/stock', [MenuController::class, 'stock']);
    Route::delete('/menu/{id}', [MenuController::class, 'destroy']);

    Route::get('/category', [CategoryController::class, 'index']);
    Route::post('/category', [CategoryController::class, 'store']);
    Route::patch('/category/update', [CategoryController::class, 'update']);
    Route::delete('/category/{id}', [CategoryController::class, 'destroy']);

    Route::get('/report', [ReportController::class, 'index']);
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [Controller::class, 'showLoginForm']);
    Route::post('/login', [Controller::class, 'login']);

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/remove/{id}', [CartController::class, 'remove']);
    Route::post('/cart/update/{id}', [CartController::class, 'update']);
    Route::post('/cart/add/{id}', [CartController::class, 'add']);

    Route::get('/menu-customer', [CustomerMenuController::class, 'index']);

    Route::get('/checkout', [OrderController::class, 'checkout']);
    Route::post('/checkout/process', [OrderController::class, 'process']);

    Route::get('/waiting/{orderCode}', [OrderController::class, 'waiting']);
});
