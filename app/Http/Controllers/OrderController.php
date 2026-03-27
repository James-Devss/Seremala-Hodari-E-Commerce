<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem; 
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create()
    {
        $cart = session()->get('cart');
        
        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = 0;
        foreach ($cart as $details) {
            $subtotal += $details['price'] * $details['quantity'];
        }

        $zonesSetting = Setting::where('key', 'delivery_zones')->first();
        $deliveryZones = [];
        
        if ($zonesSetting && $zonesSetting->value) {
            $lines = explode("\n", str_replace("\r", "", $zonesSetting->value));
            foreach ($lines as $line) {
                if (strpos($line, ':') !== false) {
                    list($loc, $fee) = explode(':', $line);
                    $deliveryZones[trim($loc)] = (int) trim($fee);
                }
            }
        }
        
        if (empty($deliveryZones)) {
            $deliveryZones = ['Nairobi' => 500, 'Kiambu' => 700, 'Nakuru' => 1200];
        }

        return view('checkout.index', compact('cart', 'subtotal', 'deliveryZones'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = 0;
        foreach ($cart as $id => $details) {
            $subtotal += $details['price'] * $details['quantity'];
        }

        $deliveryLocation = '';
        $phoneNumber = '';

        // 1. IF USER IS USING THEIR SAVED DEFAULT ADDRESS
        if ($request->input('use_default_address') == '1') {
            $deliveryLocation = Auth::user()->address;
            $phoneNumber = Auth::user()->phone;
            
        // 2. IF USER SELECTED "CHANGE" AND IS USING THE MANUAL FORM
        } else {
            $request->validate([
                'delivery_type' => 'required|in:door,pickup',
            ]);

            // --- MANUAL DOOR DELIVERY LOGIC ---
            if ($request->delivery_type === 'door') {
                $request->validate([
                    'door_phone' => 'required|string|max:20',
                    'door_county' => 'required|string|max:100',
                    'door_constituency' => 'required|string|max:100',
                    'door_ward' => 'required|string|max:100',
                    'door_street' => 'required|string|max:255',
                    'door_house' => 'required|string|max:255',
                    'door_landmark' => 'nullable|string|max:255',
                ]);

                $phoneNumber = $request->door_phone;
                
                $deliveryLocation = $request->door_house . ', ' . $request->door_street . ', ' . 
                                    ucfirst($request->door_ward) . ', ' . ucfirst($request->door_constituency) . ', ' . 
                                    ucfirst($request->door_county);
                                    
                if ($request->door_landmark) {
                    $deliveryLocation .= ' (Landmark: ' . $request->door_landmark . ')';
                }
                
                if ($request->has('save_default')) {
                    $user = Auth::user();
                    $user->phone = $request->door_phone;
                    $user->city = ucfirst($request->door_county); 
                    $user->address = $deliveryLocation;
                    $user->save();
                }

            // --- MANUAL PICKUP STATION LOGIC ---
            } else {
                $request->validate([
                    'station_id' => 'required|string|max:255',
                    'pickup_phone' => 'required|string|max:20',
                ]);
                $deliveryLocation = 'Pickup Station: ' . $request->station_id;
                $phoneNumber = $request->pickup_phone;
            }
        }

        $orderNumber = 'ORD-' . strtoupper(Str::random(10));
        $totalAmount = $subtotal + (int)$request->input('calculated_shipping', 0);

        // 1. Save Order (The "Header")
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => $orderNumber,
            'status' => 'pending',
            'total_amount' => $totalAmount,
            'payment_method' => 'Pending Selection', 
            'shipping_address' => $deliveryLocation,
            'phone_number' => $phoneNumber, 
        ]);

        // 2. Save Order Items & Deduct Inventory (NEW LOGIC ADDED HERE)
        foreach ($cart as $productId => $details) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $details['quantity'],
                'price'      => $details['price'],
            ]);

            // Deduct stock from the product table
            $product = \App\Models\Product::find($productId);
            if ($product) {
                // Ensure stock doesn't drop below zero
                $newStock = max(0, $product->stock_quantity - $details['quantity']);
                $product->update(['stock_quantity' => $newStock]);
            }
        }

        // 3. Clear Cart & Redirect to Payment
        session()->forget('cart');
        return redirect()->route('payment.select', ['order_id' => $order->id]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated to ' . $request->status);
    }

    // ==========================================
    // ADMIN METHODS
    // ==========================================

    public function adminIndex()
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);
        $orders = Order::with('user')->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function adminShow($id)
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);
        $order = Order::with('user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
}