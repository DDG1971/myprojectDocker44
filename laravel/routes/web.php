<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return 'Привет, Дмитрий!';
});
Route::resource('orders', OrderController::class);
Route::post('/orders/{order}/process', [OrderController::class, 'process'])->name('orders.process');
