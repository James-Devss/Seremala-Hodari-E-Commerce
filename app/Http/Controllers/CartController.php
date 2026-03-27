<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // 1. View the Cart
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // 2. Add an item to the Cart
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // SECURITY CHECK 1: Ensure product has stock before doing anything
        if (!$product->inStock()) {
            return redirect()->back()->with('error', 'Sorry, this product is currently out of stock.');
        }

        // Get the current cart from the session, or an empty array if it doesn't exist
        $cart = session()->get('cart', []);

        // If item already exists in cart, just add to the quantity
        if(isset($cart[$id])) {
            
            // SECURITY CHECK 2: Prevent adding more than what is available in stock
            if ($cart[$id]['quantity'] >= $product->stock_quantity) {
                return redirect()->back()->with('error', 'Cannot add more. We only have ' . $product->stock_quantity . ' in stock.');
            }
            
            $cart[$id]['quantity']++;
        } else {
            // Otherwise, add the item as a new entry
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->active_price, // FIXED: Now uses the discounted price if one exists!
                "image" => $product->image 
            ];
        }

        // Save the updated cart back to the session
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    // 3. Remove an item from the Cart
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Product removed successfully.');
        }
    }

    // 4. Clear the whole cart
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully.');
    }
}