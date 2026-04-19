<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http; 

class PayPalController extends Controller
{
    // 1. Initiate the Payment and Redirect to PayPal
    public function createTransaction($order_id)
    {
        // Override the 60-second limit: Give PHP 5 minutes to wait for the Sandbox
        set_time_limit(300);

        $order = Order::findOrFail($order_id);

        $exchangeRate = 145; 
        try {
            $apiResponse = Http::timeout(5)->get('https://open.er-api.com/v6/latest/USD');
            if ($apiResponse->successful()) {
                $rates = $apiResponse->json()['rates'];
                if (isset($rates['KES'])) {
                    $exchangeRate = $rates['KES'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('Could not fetch live exchange rate: ' . $e->getMessage());
        }

        $usdAmount = round($order->total_amount / $exchangeRate, 2);

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypal.success', ['order_id' => $order->id]),
                "cancel_url" => route('paypal.cancel', ['order_id' => $order->id]),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $usdAmount
                    ],
                    "description" => "Seremala Hodari Order #" . $order->order_number
                ]
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            
            Payment::create([
                'order_id' => $order->id,
                'method' => 'PayPal',
                'transaction_id' => $response['id'], 
                'amount' => $order->total_amount, 
                'status' => 'pending',
            ]);

            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
        }

        Log::error('PayPal Transaction Failed', ['response' => $response]);
        return redirect()->route('dashboard')->with('error', 'Something went wrong communicating with PayPal.');
    }

    // 2. Handle Successful Payment Return
    public function processSuccess(Request $request)
    {
        // Override the 60-second limit: Give PHP 5 minutes to wait for the final receipt
        set_time_limit(300);

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            
            $payment = Payment::where('transaction_id', $request['token'])->first();
            
            if ($payment) {
                $payment->update(['status' => 'completed']);
                $payment->order->update(['status' => 'To be shipped']); // <--- FIXED HERE
            }

            return redirect()->route('dashboard')->with('success', 'Payment successful! Your furniture order is now Paid.');
        }

        return redirect()->route('dashboard')->with('error', 'Payment was declined or failed.');
    }

    // 3. Handle Cancelled Payment
    public function processCancel(Request $request)
    {
        return redirect()->route('dashboard')->with('error', 'You cancelled the PayPal payment.');
    }
}