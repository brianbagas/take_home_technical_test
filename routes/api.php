<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;

Route::get('/transactions', [TransactionController::class, 'index']);
Route::post('/checkout', [TransactionController::class, 'store']);
Route::get('/transactions/{transaction_id}', [TransactionController::class, 'transactionById']);
Route::put('/payment/{transaction_id}', [TransactionController::class, 'processPayment']);