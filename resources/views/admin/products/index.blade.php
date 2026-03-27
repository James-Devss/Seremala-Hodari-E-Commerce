<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Inventory') }}
            </h2>
            <a href="{{ route('products.create') }}" class="bg-[#566d46] text-white px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-[#455838] transition shadow-sm">
                + Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#faf9f6] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div id="success-alert" class="mb-6 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl flex justify-between items-center transition-opacity duration-500 shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-bold text-sm">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="document.getElementById('success-alert').style.display='none'" class="text-green-700 hover:text-green-900 text-xl font-bold outline-none">&times;</button>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <div class="p-4 md:p-6 border-b border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <form action="{{ route('admin.products.index') }}" method="GET" class="w-full sm:max-w-md relative">
                        <div class="relative flex items-center">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products or categories..." class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-gray-200 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20 text-sm transition-shadow shadow-sm bg-white">
                            
                            @if(request('search'))
                                <a href="{{ route('admin.products.index') }}" class="absolute right-3 text-gray-400 hover:text-red-500 transition tooltip" title="Clear Search">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>
                    </form>
                    
                    @if(request('search'))
                        <p class="text-sm font-bold text-gray-500">
                            Found <span class="text-[#566d46]">{{ $products->total() }}</span> results
                        </p>
                    @endif
                </div>

                <div class="overflow-x-auto p-2">
                    <table class="w-full text-left text-sm text-gray-600 whitespace-nowrap">
                        <thead class="text-gray-500 uppercase text-[10px] font-black tracking-widest border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-5">Product</th>
                                <th class="px-6 py-5">Category</th>
                                <th class="px-6 py-5">Price</th>
                                <th class="px-6 py-5">Stock</th>
                                <th class="px-6 py-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($products as $product)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover border border-gray-100 shadow-sm">
                                            @else
                                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 shadow-sm">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                            <span class="font-bold text-gray-900 text-sm">{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                                            {{ $product->category->name ?? 'Uncategorized' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-black text-gray-900">
                                        Ksh {{ number_format($product->price) }}
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        @if($product->stock_quantity > 10)
                                            <span class="text-green-700 font-bold text-xs flex items-center gap-2">
                                                <div class="w-2 h-2 rounded-full bg-green-500 shadow-sm"></div>
                                                {{ $product->stock_quantity }} in stock
                                            </span>
                                        @elseif($product->stock_quantity > 0)
                                            <span class="text-yellow-700 font-bold text-xs flex items-center gap-2">
                                                <div class="w-2 h-2 rounded-full bg-yellow-500 shadow-sm animate-pulse"></div>
                                                Only {{ $product->stock_quantity }} left
                                            </span>
                                        @else
                                            <span class="text-red-600 font-bold text-xs flex items-center gap-2">
                                                <div class="w-2 h-2 rounded-full bg-red-500 shadow-sm"></div>
                                                Out of Stock
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-block bg-[#d97d43]/10 text-[#d97d43] hover:bg-[#d97d43] hover:text-white font-bold text-xs px-5 py-2.5 rounded-lg transition">
                                            Manage
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="text-gray-300 text-5xl mb-4">🔍</div>
                                        <p class="text-gray-500 font-bold text-lg">No products found matching "{{ request('search') }}".</p>
                                        <a href="{{ route('admin.products.index') }}" class="text-[#566d46] font-bold mt-2 inline-block hover:underline">Clear Search &rarr;</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($products->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 mt-2 bg-gray-50/30">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>