<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);
        
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Category created successfully!');
    }

    // NEW: Show the Edit Form
    public function edit($id)
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);

        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    // NEW: Save the updated Category
    public function update(Request $request, $id)
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);

        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) // Auto-updates the URL slug if name changes!
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);

        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Category removed successfully!');
    }
}