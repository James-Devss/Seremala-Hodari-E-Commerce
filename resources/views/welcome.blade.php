<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seremala Hodari Furnitures</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-[#faf9f6] text-gray-800 font-sans">

    <header class="sticky top-0 z-50 flex flex-col w-full shadow-md">
        
        <div class="bg-[#faf9f6] border-b border-gray-200/60">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20 gap-8">
                    
                    <a href="/" class="flex items-center space-x-3 shrink-0 group">
                        <div class="bg-white p-1.5 rounded-lg shadow-sm border border-gray-100 group-hover:scale-105 transition-transform">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-10 object-cover rounded-md">
                        </div>
                        <h1 class="text-[#4a362c] text-xl font-black tracking-tight">Seremala Hodari</h1>
                    </a>

                    <div class="flex-1 max-w-3xl relative group">
                        <div class="relative flex items-center w-full h-11 rounded-full bg-white border border-gray-300 focus-within:border-[#566d46] focus-within:ring-2 focus-within:ring-[#566d46]/20 transition-all shadow-sm overflow-hidden">
                            <input type="text" placeholder="Search products, categories..." class="w-full h-full pl-5 pr-12 text-sm text-gray-700 bg-transparent border-none focus:ring-0 outline-none">
                            <button class="absolute right-0 top-0 h-full px-4 text-[#566d46] hover:text-[#455838] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                        </div>
                        
                        <div class="absolute w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl hidden group-focus-within:block z-50 overflow-hidden">
                            <div class="p-4 border-b border-gray-100">
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Category Suggestions</p>
                                <div class="flex gap-2">
                                    <span class="bg-[#f0ede6] text-[#4a362c] text-xs px-3 py-1 rounded-full cursor-pointer hover:bg-[#566d46] hover:text-white transition">Modern Sofas</span>
                                    <span class="bg-[#f0ede6] text-[#4a362c] text-xs px-3 py-1 rounded-full cursor-pointer hover:bg-[#566d46] hover:text-white transition">Oak Desks</span>
                                </div>
                            </div>
                            <div class="p-4">
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Instant Results</p>
                                <a href="#" class="flex items-center gap-4 hover:bg-gray-50 p-2 rounded-xl transition">
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=100&q=80');"></div>
                                    <div>
                                        <h4 class="text-sm font-bold text-[#4a362c]">Lamu Leather Sofa</h4>
                                        <p class="text-xs text-gray-500">Living Room</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-6 shrink-0">
                        <div class="flex items-center text-sm font-medium">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-[#5a463c] hover:text-[#566d46] transition flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        My Account
                                    </a>
                                @else
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('login') }}" class="text-[#5a463c] hover:text-[#566d46] transition">Log in</a>
                                        <span class="text-gray-300">|</span>
                                        <a href="{{ route('register') }}" class="bg-[#566d46] text-white px-4 py-2 rounded-full hover:bg-[#455838] transition shadow-sm">Register</a>
                                    </div>
                                @endauth
                            @endif
                        </div>

                        <div class="relative group cursor-pointer">
                            <div class="flex items-center gap-2 text-[#5a463c] hover:text-[#d97d43] transition">
                                <div class="relative">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white border-b border-gray-200">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-12 flex items-center space-x-8 text-sm font-bold text-[#4a362c]">
                <a href="/" class="hover:text-[#566d46] transition">Home</a>
                <a href="/shop" class="hover:text-[#566d46] transition">Shop All</a>
                <a href="/shop" class="hover:text-[#566d46] transition">Living Room</a>
                <a href="/shop" class="hover:text-[#566d46] transition">Bedroom</a>
                <a href="/shop" class="hover:text-[#566d46] transition">Office Furniture</a>
            </div>
        </div>
    </header>

    <div class="relative w-full h-[80vh] bg-cover bg-center flex items-center justify-center" style="background-image: url('{{ asset('images/background.png') }}');">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-[1px]"></div>
        
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto flex flex-col items-center">
            <div class="bg-white/90 backdrop-blur-md p-3 rounded-2xl shadow-2xl mb-6 border border-white/40">
                <img src="{{ asset('images/logo.png') }}" alt="Seremala Hodari Logo" class="w-20 h-20 object-cover rounded-xl">
            </div>

            <h1 class="text-5xl md:text-7xl font-black text-white drop-shadow-xl mb-4 tracking-tight">Crafted for Comfort</h1>
            <p class="text-lg md:text-2xl text-gray-100 font-medium mb-10 drop-shadow-md">Discover premium, sustainable carpentry for your modern home.</p>
            
            <a href="{{ route('home') }}" class="bg-[#566d46] hover:bg-[#455838] text-white font-bold py-4 px-10 rounded-full transition shadow-2xl text-lg tracking-wide transform hover:scale-105 border border-white/20">Shop the Collection</a>
        </div>
    </div>

    <div class="bg-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-[#4a362c]">Featured Products</h2>
                    <p class="text-gray-500 mt-2">Highly rated by our customers</p>
                </div>
                <a href="{{ route('home') }}" class="hidden sm:inline-block font-bold text-[#566d46] hover:text-[#455838]">View All Shop &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    // Fetch 4 dynamic active products with their reviews
                    $featuredProducts = \App\Models\Product::with('reviews')->where('status', 'active')->latest()->take(4)->get();
                @endphp

                @foreach($featuredProducts as $product)
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
                        
                        <div class="relative h-64 bg-gray-50 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                            
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-[2px]">
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-white text-gray-900 w-12 h-12 rounded-full flex items-center justify-center hover:bg-[#566d46] hover:text-white transition shadow-lg transform hover:scale-110" title="Add to Cart">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </button>
                                </form>
                                <a href="{{ route('products.show', $product->slug) }}" class="bg-white text-gray-900 w-12 h-12 rounded-full flex items-center justify-center hover:bg-[#d97d43] hover:text-white transition shadow-lg transform hover:scale-110" title="View Details">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                            </div>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-[#4a362c] text-lg leading-tight mb-1 truncate">{{ $product->name }}</h3>
                                
                                @php
                                    $avgRating = $product->reviews->avg('rating') ?? 0;
                                    $reviewCount = $product->reviews->count();
                                @endphp
                                <div class="flex items-center gap-1 mb-3">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    @endfor
                                    <span class="text-xs font-bold text-gray-400 ml-1">({{ $reviewCount }})</span>
                                </div>
                            </div>
                            <div class="font-black text-xl text-[#566d46]">Ksh {{ number_format($product->price) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-bold text-[#4a362c] mb-4">Explore Our Collections</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">Discover pieces crafted with precision and passion, designed to elevate every corner of your home.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300 group cursor-pointer">
                <div class="h-72 bg-gray-200 bg-cover bg-center transform group-hover:scale-105 transition-transform duration-700" style="background-image: url('https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
                <div class="p-8 relative bg-white">
                    <h3 class="text-2xl font-bold text-[#4a362c] mb-2">Living Room</h3>
                    <p class="text-gray-600 mb-6">Sofas, coffee tables, and entertainment centers built for relaxation.</p>
                    <a href="/shop" class="text-[#566d46] font-bold group-hover:text-[#d97d43] transition flex items-center">Shop Living Room <span class="ml-2 group-hover:translate-x-2 transition-transform">&rarr;</span></a>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300 group cursor-pointer">
                <div class="h-72 bg-gray-200 bg-cover bg-center transform group-hover:scale-105 transition-transform duration-700" style="background-image: url('https://images.unsplash.com/photo-1505693314120-0d443867891c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
                <div class="p-8 relative bg-white">
                    <h3 class="text-2xl font-bold text-[#4a362c] mb-2">Bedroom</h3>
                    <p class="text-gray-600 mb-6">Beds, wardrobes, and nightstands for your personal sanctuary.</p>
                    <a href="/shop" class="text-[#566d46] font-bold group-hover:text-[#d97d43] transition flex items-center">Shop Bedroom <span class="ml-2 group-hover:translate-x-2 transition-transform">&rarr;</span></a>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300 group cursor-pointer">
                <div class="h-72 bg-gray-200 bg-cover bg-center transform group-hover:scale-105 transition-transform duration-700" style="background-image: url('https://images.unsplash.com/photo-1524758631624-e2822e304c36?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
                <div class="p-8 relative bg-white">
                    <h3 class="text-2xl font-bold text-[#4a362c] mb-2">Office Space</h3>
                    <p class="text-gray-600 mb-6">Ergonomic desks and premium shelving to boost your productivity.</p>
                    <a href="/shop" class="text-[#566d46] font-bold group-hover:text-[#d97d43] transition flex items-center">Shop Office <span class="ml-2 group-hover:translate-x-2 transition-transform">&rarr;</span></a>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-[#4a362c] text-white py-12 border-t border-[#3a2a22]">
        <div class="max-w-[1400px] mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold tracking-wide mb-4">Seremala Hodari</h2>
            <p class="text-gray-300 text-sm mb-6">Master craftsmanship from Nairobi to your home.</p>
            <p class="text-gray-400 text-xs">&copy; 2026 Seremala Hodari Furnitures. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>