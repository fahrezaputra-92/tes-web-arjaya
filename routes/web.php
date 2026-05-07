<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesOrderController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    if (Auth::check()) {
        /** @var User $user */
        $user = Auth::user();

        return redirect()->to('dashboard');
    }
    return view('auth.login');
})->name('home');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', function () {
        return view('dashboard.index');
    })->name('dashboard');


    Route::prefix('customer')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/', [CustomerController::class, 'store'])->name('customers.store');
        Route::put('/{customer}', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::delete('/{customer}', [CustomerController::class, 'delete'])->name('customers.delete');
    });

    Route::prefix('product')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('products.index');
        Route::post('/', [ProductController::class, 'store'])->name('products.store');
        Route::put('/{product}', [ProductController::class, 'edit'])->name('products.edit');
        Route::delete('/{product}', [ProductController::class, 'delete'])->name('products.delete');
    });

    Route::prefix('sales-order')->group(function () {
        Route::get('/', [SalesOrderController::class, 'index'])->name('sales-orders.index');
        Route::post('/', [SalesOrderController::class, 'store'])->name('sales-orders.store');
        Route::delete('/{salesOrder}', [SalesOrderController::class, 'delete'])->name('sales-orders.delete');
    });
});
