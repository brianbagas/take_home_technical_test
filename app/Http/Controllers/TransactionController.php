<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $allTransactions = Transaction::all();
            return response()->json($allTransactions, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve transactions', 'message' => $e->getMessage()], 500);
        }

    }
    public function transactionById(String $transaction_id)
    {
        $transaction = Transaction::where('transaction_id', $transaction_id)->first();
        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }
        return response()->json(['data' => [
            'transaction_id' => $transaction->transaction_id,
            'merchant_order_id' => $transaction->merchant_order_id,
            'amount' => $transaction->amount,
            'customer_name' => $transaction->customer_name,
            'payment_status' => $transaction->status,
            'created_at' => $transaction->created_at,
            'pay_at' => $transaction->paid_at,
        ]], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $transactionId = 'TRX'.uniqid();
        try {
            $validatedData = $request->validate([
                'merchant_order_id' => 'required|unique:transactions',
                'customer_name' => 'required|string|max:255',
                'customer_email' => 'required|email|max:255',
                'amount' => 'required|numeric|gt:0',
                'currency' => 'required|string|max:3',
                'callback_url' => 'required|url',
                'return_url' => 'required|url',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $transaction = Transaction::create(
                $validatedData + ['status' => 'PENDING','transaction_id' => $transactionId]
            );
            DB::commit();
            return response()->json([
                'transaction_id' => $transaction->transaction_id,
                "checkout_url" => "http://localhost/payment/{$transaction->transaction_id}",
                'Status' => $transaction->status
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create transaction', 'message' => $e->getMessage()], 500);
        }
        
    }

    public function getPayment(String $transaction_id)
    {
        $gettransaction = Transaction::where('transaction_id', $transaction_id)->first();
    
        if (!$gettransaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }


        // Redirect to the return URL with the transaction status
        return response()->json([
            'merchant_order_id' => $gettransaction->merchant_order_id,
            'customer_name' => $gettransaction->customer_name,
            'amount' => $gettransaction->amount,
            'payment_status' => $gettransaction->status,
        ]);
    }

    public function processPayment(String $transaction_id)
    {
        if (!$transaction_id) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }
        $dataTransaction = Transaction::where('transaction_id', $transaction_id)->first();

        // Simulate payment processing
        if( $dataTransaction->status === 'PAID') {
            return response()->json(['error' => 'Transaction already paid'], 400);
        }
        $dataTransaction->status = 'PAID';
        $dataTransaction->paid_at = now();
        $dataTransaction->save();

        // Redirect to the return URL with the transaction status
        return response()->json([
            'merchant_order_id' => $dataTransaction->merchant_order_id,
            'customer_name' => $dataTransaction->customer_name,
            'amount' => $dataTransaction->amount,
            'payment_status' => $dataTransaction->status,
            'pay_at' => $dataTransaction->paid_at,
            'return_url' => $dataTransaction->return_url,
            'message' => 'Payment processed successfully',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }
}
