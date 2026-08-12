<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_id',
        'merchant_order_id',
        'customer_name',
        'customer_email',
        'amount',
        'currency',
        'callback_url',
        'return_url',
        'status',
        'paid_at',
    ];
}
