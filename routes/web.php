<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. DEFAULT ROUTE: When you open the site, go straight to Register
Route::get('/', function () {
    return redirect('/register');
});

// 2. AUTHENTICATION ROUTES
Route::get('/login', function () { 
    return view('auth.login'); 
});

Route::get('/register', function () { 
    return view('auth.register'); 
});

// 3. ORDER ROUTES (Dashboard & Creation)
Route::get('/orders', [OrderController::class, 'index']);
Route::get('/orders/create', function () {
    return view('orders.create');
});

// 4. POST ROUTES (Handling data submissions)
Route::post('/orders/store', [OrderController::class, 'store']);
Route::post('/orders/{id}/complete', [OrderController::class, 'complete']);