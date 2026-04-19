<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    // 1. Generate Access Token
    private function getAccessToken()
    {
        $consumerKey = env('MPESA_CONSUMER_KEY');
        $consumerSecret = env('MPESA_CONSUMER_SECRET');
        $credentials = base64_encode($consumerKey . ':' . $consumerSecret);

        $response = Http::timeout(15)->withHeaders([
            'Authorization' => 'Basic ' . $credentials
        ])->get('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');

        return $response->json()['access_token'];
    }

    // Show the Payment Selection Page
    public function selectMethod($order_id)
    {
        $order = Order::findOrFail($order_id);
        
        // Ensure this user actually owns the order
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // --- FETCH REAL-TIME EXCHANGE RATE ---
        $exchangeRate = 145; // A safe fallback rate just in case the API is down
        try {
            $response = Http::timeout(5)->get('https://open.er-api.com/v6/latest/USD');
            if ($response->successful()) {
                $rates = $response->json()['rates'];
                if (isset($rates['KES'])) {
                    $exchangeRate = $rates['KES'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('Could not fetch live exchange rate: ' . $e->getMessage());
        }

        // Convert the cart total to USD
        $usdAmount = round($order->total_amount / $exchangeRate, 2);

        return view('payment.select', compact('order', 'usdAmount'));
    }

    // Handle the "Proceed" Button Click
    public function processGateway(Request $request, $order_id)
    {
        $request->validate([
            'payment_method' => 'required|in:mpesa,paypal',
            'phone_number' => 'nullable|string|max:20'
        ]);

        $order = Order::findOrFail($order_id);

        if ($request->payment_method === 'mpesa') {
            
            // If the user edited the phone number in the modal, update the order!
            if ($request->filled('phone_number') && $request->phone_number !== $order->phone_number) {
                $order->update(['phone_number' => $request->phone_number]);
            }

            // Trigger the M-Pesa STK Push
            return $this->stkPush($order->id);
            
        } else {
            return redirect()->route('paypal.pay', ['order_id' => $order_id]);
        }
    }

    // 2. Initiate STK Push
    public function stkPush($order_id)
    {
        $order = Order::findOrFail($order_id);
        
        $phone = $order->phone_number; 
        
        // --- SMART FORMATTER FOR SAFARICOM ---
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
            $phone = '254' . $phone;
        }

        $amount = (int) $order->total_amount;

        $timestamp = date('YmdHis');
        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $password = base64_encode($shortcode . $passkey . $timestamp);

        $token = $this->getAccessToken();

        try {
            $response = Http::timeout(45)->withToken($token)->post('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone, 
                'PartyB' => $shortcode,
                'PhoneNumber' => $phone, 
                
                // UNCHANGED: Your live Ngrok Tunnel URL!
                'CallBackURL' => 'https://felicia-ungrappling-molly.ngrok-free.dev/mpesa/callback', 
                
                'AccountReference' => 'Seremala Hodari',
                'TransactionDesc' => 'Payment for Order ' . $order->id,
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['ResponseCode']) && $responseData['ResponseCode'] == "0") {
                
                Payment::create([
                    'order_id' => $order->id,
                    'method' => 'M-Pesa',
                    'transaction_id' => $responseData['CheckoutRequestID'], 
                    'amount' => $order->total_amount, 
                    'status' => 'pending',
                ]);

                // NEW: Redirect to the waiting page so the Javascript can poll for the callback!
                return redirect()->route('payment.waiting', ['order_id' => $order->id]);
            }

            Log::error('M-Pesa STK Push Failed', [
                'status' => $response->status(),
                'raw_body' => $response->body()
            ]);
            return back()->with('error', 'Failed to initiate payment. Please try again.');

        } catch (\Exception $e) {
            Log::error('Safaricom Daraja Connection Error: ' . $e->getMessage());
            return back()->with('error', 'Safaricom M-Pesa is currently responding slowly. Please try again in a few minutes.');
        }
    }

    // --- NEW: Show the Waiting Page ---
    public function waiting($order_id)
    {
        $order = Order::findOrFail($order_id);
        
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('payment.waiting', compact('order'));
    }

    // --- NEW: API Endpoint to check status via Javascript ---
    public function checkStatus($order_id)
    {
        $order = Order::findOrFail($order_id);
        
        if ($order->user_id !== Auth::id()) {
            return response()->json(['status' => 'error'], 403);
        }

        // Return the current status of the order (pending, completed, or failed)
        return response()->json(['status' => strtolower($order->status)]);
    }

    // 3. Handle Callback (When user enters PIN)
    public function callback(Request $request)
    {
        Log::info('M-Pesa Callback Data:', $request->all());
        
        $stkCallback = $request->input('Body.stkCallback');

        if ($stkCallback) {
            $resultCode = $stkCallback['ResultCode'];
            $checkoutRequestID = $stkCallback['CheckoutRequestID'];

            $payment = Payment::where('transaction_id', $checkoutRequestID)->first();

            if ($payment) {
                if ($resultCode == 0) {
                    $payment->update(['status' => 'completed']);
                    $payment->order->update(['status' => 'To be shipped']); // <--- FIXED HERE
                } else {
                    $payment->update(['status' => 'failed']);
                    $payment->order->update(['status' => 'failed']);
                }
            }
        }
        
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}