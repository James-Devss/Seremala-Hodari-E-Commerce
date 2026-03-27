<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Storage; 

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $sliderSlides = [
            [
                'image' => asset('images/slider/living-room.jpg'), 
                'heading' => 'Modern Comfort for Your Home',
                'subtext' => 'Discover our new collection of modular sofas and coffee tables.',
                'button_text' => 'Shop Living Room',
                'category' => 'Living Room',
            ],
            [
                'image' => asset('images/slider/bedroom.jpg'),
                'heading' => 'Restful Nights Await',
                'subtext' => 'Handcrafted bed frames and premium memory foam mattresses.',
                'button_text' => 'Explore Bedroom',
                'category' => 'Bedroom',
            ],
            [
                'image' => asset('images/slider/office.jpg'),
                'heading' => 'Elevate Your Workspace',
                'subtext' => 'Ergonomic chairs and desks designed for peak productivity.',
                'button_text' => 'View Office Gear',
                'category' => 'Office Space',
            ],
            [
                'image' => asset('images/slider/dining.jpg'), 
                'heading' => 'Gather Round the Table', 
                'subtext' => 'Elegant dining sets and sideboards for unforgettable meals.', 
                'button_text' => 'Shop Dining Room', 
                'category' => 'Dining',
            ],
        ];

        $query = Product::where('status', 'active')->with(['category', 'reviews']);

        if ($request->has('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('name', $categorySlug);
            });
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories', 'sliderSlides'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'active')
            ->with(['category', 'reviews.user']) 
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('reviews')
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $search = $request->input('query');

        $products = Product::where('status', 'active')
            ->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            })
            ->with(['category', 'reviews'])
            ->paginate(12);

        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    // ==========================================
    // ADMIN METHODS
    // ==========================================

    public function create()
    {
        // --- UPDATED ADMIN EMAIL ---
        if (Auth::user()->email !== 'seremalahodariadmin@gmail.com') abort(403, 'Unauthorized');
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock_quantity' => 'required|integer|min:0', 
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'stock_quantity' => $request->stock_quantity, 
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully!');
    }

    public function adminIndex(Request $request)
    {
        // --- UPDATED ADMIN EMAIL ---
        if (Auth::user()->email !== 'seremalahodariadmin@gmail.com') abort(403);
        
        $query = Product::with('category')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhereHas('category', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
        }

        $products = $query->paginate(20)->appends($request->all());
        return view('admin.products.index', compact('products'));
    }

    public function edit($id)
    {
        // --- UPDATED ADMIN EMAIL ---
        if (Auth::user()->email !== 'seremalahodariadmin@gmail.com') abort(403);
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        // --- UPDATED ADMIN EMAIL ---
        if (Auth::user()->email !== 'seremalahodariadmin@gmail.com') abort(403);

        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock_quantity' => 'required|integer|min:0', 
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        if ($product->name !== $request->name) {
            $product->slug = Str::slug($request->name) . '-' . time();
        }

        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->stock_quantity = $request->stock_quantity; 
        $product->description = $request->description;
        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        // --- UPDATED ADMIN EMAIL ---
        if (Auth::user()->email !== 'seremalahodariadmin@gmail.com') abort(403);

        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product removed from shop.');
    }
}