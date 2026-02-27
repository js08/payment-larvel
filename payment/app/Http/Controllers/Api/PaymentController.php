<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store;
use Illuminate\Support\Str;
use App\Models\Payment;
//use App\Jobs\Process711Payment;

class PaymentController extends Controller
{
   
    public function store(Request $request)
    {
        // 1. VALIDATION (Checking the "Order")
        // We make sure the pump sent us a store_id and an amount.
        $validated = $request->validate([
            'store_code' => 'required|exists:stores,store_code',
            'pump_id'    => 'required|exists:pumps,id',
            'amount'     => 'required|numeric|min:1',
        ]);

        // 2. PREPARATION
        // We find the internal ID of the store and create a unique receipt ID (UUID).
        $store = Store::where('store_code', $request->store_code)->first();
        $transactionId = (string) Str::uuid();

        // 3. THE HAND-OFF (The Reactive Part)
        // Instead of waiting for the bank, we record the "Intent" in MySQL
        // and throw the heavy work into the Queue.
        $payment = Payment::create([
            'transaction_id' => $transactionId,
            'store_id'       => $store->id,
            'pump_id'        => $request->pump_id,
            'amount'         => $request->amount,
            'status'         => 'PENDING',
        ]);

        // Dispatch the background worker (The Heavy Lifter)
       // Process711Payment::dispatch($payment);

        // 4. RESPONSE
        // We tell the pump: "I've started the process. Here is your tracking ID."
        return response()->json([
            'message' => 'Payment processing started',
            'transaction_id' => $transactionId,
            'status' => 'PENDING'
        ], 202); // 202 means "Accepted but not finished"
    }

    /**
     * This method lets the pump "Check In" to see if the payment is done.
     */
    public function show($transactionId)
    {
        $payment = Payment::where('transaction_id', $transactionId)->firstOrFail();

        return response()->json([
            'transaction_id' => $payment->transaction_id,
            'status' => $payment->status,
        ]);
    }
}
