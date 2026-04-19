<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-900">&larr; Back</a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage: {{ $product->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-2 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-[#4a362c] mb-6">Edit Product Details</h3>

                @if ($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Product Name</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Category</label>
                            <select name="category_id" required class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20 bg-white">
                                <option value="">Select a category...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Regular Price (Ksh)</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57" required class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1 flex items-center gap-1">
                                Discount Price
                                <span class="text-xs text-gray-400 font-normal">(Optional)</span>
                            </label>
                            <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" min="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57" class="w-full rounded-xl border-gray-300 focus:border-[#d97d43] focus:ring focus:ring-[#d97d43]/20 text-[#d97d43] font-bold" placeholder="Leave empty if none">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Stock Quantity</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required onkeypress="return event.charCode >= 48 && event.charCode <= 57" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Product Description</label>
                        <textarea name="description" rows="5" required class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Update Image (Leave blank to keep current image)</label>
                        @if($product->image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-32 h-32 object-cover rounded-xl border">
                            </div>
                        @endif
                        <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#f0ede6] file:text-[#4a362c] hover:file:bg-[#e0ddd6]">
                    </div>

                    <button type="submit" class="w-full bg-[#566d46] text-white font-bold py-3 rounded-xl hover:bg-[#455838] transition">
                        Save Changes
                    </button>
                </form>
            </div>

            <div class="space-y-8">
                <div class="bg-red-50 p-6 rounded-2xl border border-red-100">
                    <h3 class="text-lg font-bold text-red-800 mb-2">Danger Zone</h3>
                    <p class="text-sm text-red-600 mb-4">Removing this product will hide it from the shop immediately. This action cannot be undone.</p>
                    
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white font-bold py-3 rounded-xl hover:bg-red-700 transition shadow-sm">
                            Remove Product from Shop
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>