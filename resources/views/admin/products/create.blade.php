<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-8">
                
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Product Details</h3>

                @if ($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Product Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#566d46] focus:border-[#566d46]" placeholder="e.g. Modern Leather Sofa">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Category</label>
                            <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#566d46] focus:border-[#566d46]">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Regular Price (Ksh)</label>
                            <input type="number" name="price" value="{{ old('price') }}" min="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#566d46] focus:border-[#566d46]">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-1">
                                Discount Price
                                <span class="text-xs text-gray-400 font-normal">(Optional)</span>
                            </label>
                            <input type="number" name="discount_price" value="{{ old('discount_price') }}" min="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#d97d43] focus:border-[#d97d43] text-[#d97d43] font-bold" placeholder="Leave empty if none">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Stock Quantity</label>
                            <input type="number" name="stock_quantity" required value="{{ old('stock_quantity', 0) }}" min="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#566d46] focus:border-[#566d46]">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Product Image</label>
                        <input type="file" name="image" required class="w-full border border-gray-300 rounded-md p-2 bg-gray-50 text-sm">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="5" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#566d46] focus:border-[#566d46]" placeholder="Describe the material, dimensions, and style...">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.products.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-bold hover:bg-gray-200 transition">Cancel</a>
                        <button type="submit" class="px-8 py-3 bg-[#566d46] text-white rounded-lg font-bold hover:bg-[#455838] transition shadow-lg">
                            Save Product
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>