<?php

use Illuminate\Support\Facades\Route;

Route::get('/payment/{transaction_id}', function ($transaction_id) {
    return view('Checkout', ['transaction_id' => $transaction_id]);
});
Route::get('/', function () {
    return view('Welcome');
});

