<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <title>Seremala Hodari Furnitures | Premium Handcrafted Designs</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script> 
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-[#faf9f6] text-gray-800 font-sans relative flex flex-col min-h-screen">

    <header class="sticky top-0 z-50 flex flex-col w-full shadow-md">
        <div class="bg-[#faf9f6] border-b border-gray-200/60 relative z-20">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20 gap-8">
                    
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 shrink-0 group">
                        <div class="bg-white p-1.5 rounded-lg shadow-sm border border-gray-100 group-hover:scale-105 transition-transform">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-10 object-cover rounded-md">
                        </div>
                        <h1 class="text-[#4a362c] text-xl font-black tracking-tight">Seremala Hodari</h1>
                    </a>

                    <form action="{{ route('products.search') }}#shop-all" method="GET" class="flex-1 max-w-3xl relative group hidden md:block">
                        <div class="relative flex items-center w-full h-11 rounded-full bg-white border border-gray-300 focus-within:border-[#566d46] focus-within:ring-2 focus-within:ring-[#566d46]/20 transition-all shadow-sm overflow-hidden">
                            <input type="text" name="query" value="{{ request('query') }}" placeholder="Search products, categories..." class="w-full h-full pl-5 pr-12 text-sm text-gray-700 bg-transparent border-none focus:ring-0 outline-none">
                            <button type="submit" class="absolute right-0 top-0 h-full px-4 text-[#566d46] hover:text-[#455838] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                        </div>
                    </form>

                    <div class="flex items-center space-x-6 shrink-0 h-full">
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

                        <div class="relative group h-full flex items-center">
                            <a href="{{ route('cart.index') }}" class="flex items-center gap-2 text-[#5a463c] group-hover:text-[#d97d43] transition py-4">
                                <div class="relative">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    @if(session('cart') && count(session('cart')) > 0)
                                        <span class="absolute -top-1.5 -right-2 bg-[#d97d43] text-white text-[10px] font-bold h-4 w-4 rounded-full flex items-center justify-center shadow-md">
                                            {{ count(session('cart')) }}
                                        </span>
                                    @endif
                                </div>
                            </a>

                            <div class="absolute right-0 top-full mt-[-10px] w-80 bg-white border border-gray-100 rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right z-50">
                                @if(session('cart') && count(session('cart')) > 0)
                                    <div class="p-4 border-b border-gray-100">
                                        <h3 class="font-bold text-[#4a362c]">Your Cart</h3>
                                    </div>
                                    <div class="p-4 space-y-4 max-h-60 overflow-y-auto">
                                        @php $subtotal = 0; @endphp
                                        @foreach(session('cart') as $id => $details)
                                            @php $subtotal += $details['price'] * $details['quantity']; @endphp
                                            <div class="flex gap-3">
                                                @if(isset($details['image']) && $details['image'])
                                                    <img src="{{ asset('storage/' . $details['image']) }}" class="w-12 h-12 bg-gray-100 rounded object-cover" alt="Product">
                                                @else
                                                    <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
                                                @endif
                                                <div class="flex-1">
                                                    <p class="text-sm font-bold text-[#4a362c] leading-tight truncate w-40">{{ $details['name'] ?? 'Furniture Item' }}</p>
                                                    <p class="text-xs text-gray-500">Qty: {{ $details['quantity'] }} × Ksh {{ number_format($details['price']) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-b-2xl border-t border-gray-100">
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-sm text-gray-600 font-bold">Subtotal:</span>
                                            <span class="text-lg font-black text-[#566d46]">Ksh {{ number_format($subtotal) }}</span>
                                        </div>
                                        <a href="{{ route('cart.index') }}" class="block w-full text-center bg-[#4a362c] text-white py-2.5 rounded-xl text-sm font-bold hover:bg-[#3a2a22] transition">View Cart & Checkout</a>
                                    </div>
                                @else
                                    <div class="p-8 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        <p class="font-medium">Your cart is empty.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-12 flex items-center space-x-8 text-sm font-bold text-[#4a362c] overflow-x-auto whitespace-nowrap hide-scrollbar">
                <a href="{{ route('home') }}" class="hover:text-[#566d46] transition">Shop All</a>
                <a href="{{ route('home', ['category' => 'Living Room']) }}" class="hover:text-[#566d46] transition">Living Room</a>
                <a href="{{ route('home', ['category' => 'Bedroom']) }}" class="hover:text-[#566d46] transition">Bedroom</a>
                <a href="{{ route('home', ['category' => 'Office Space']) }}" class="hover:text-[#566d46] transition">Office Furniture</a>
                <a href="{{ route('home', ['category' => 'Dining']) }}" class="hover:text-[#566d46] transition">Dining</a>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 absolute top-32 left-0 right-0 z-50 flex justify-center">
            <div class="bg-[#566d46] text-white px-6 py-4 rounded-lg shadow-2xl flex items-center justify-between min-w-[300px] animate-bounce">
                <div class="flex items-center">
                    <span class="font-bold text-lg">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.style.display='none'" class="ml-6 text-white hover:text-gray-200 transition">✖</button>
            </div>
        </div>
    @endif

    @if(request()->is('/') && !request()->has('category') && !request()->has('query') && isset($sliderSlides) && count($sliderSlides) > 0)
    <div x-data="{ activeSlide: 0, totalSlides: {{ count($sliderSlides) }} }"
         x-init="setInterval(() => { activeSlide = (activeSlide + 1) % totalSlides }, 4000)"
         class="relative bg-gray-100 h-[500px] md:h-[600px] overflow-hidden group">
        
        <div class="absolute inset-0 z-0">
            @foreach($sliderSlides as $index => $slide)
            <div x-show="activeSlide === {{ $index }}"
                 x-transition:enter="transition-opacity duration-1000 ease-linear"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity duration-1000 ease-linear"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 flex items-center justify-center">
                <img src="{{ $slide['image'] }}" alt="{{ $slide['category'] }} Collection" class="w-full h-full object-cover opacity-90">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent"></div>
            </div>
            @endforeach
        </div>
        
        <div class="relative z-10 max-w-[1400px] mx-auto px-4 w-full flex items-center h-full">
            <div class="max-w-xl text-white">
                <span class="uppercase tracking-widest text-sm font-semibold mb-3 block text-[#d97d43]">NEW COLLECTION {{ date('Y') }}</span>
                
                @foreach($sliderSlides as $index => $slide)
                <div x-show="activeSlide === {{ $index }}"
                     x-transition:enter="transition-all duration-700 delay-300 ease-out"
                     x-transition:enter-start="opacity-0 translate-y-6"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="mb-6">
                    <h1 class="text-5xl md:text-6xl font-extrabold mb-4 leading-tight drop-shadow-lg">
                        {{ $slide['heading'] }}
                    </h1>
                    <p class="text-lg text-gray-200 mb-8 font-light drop-shadow-md leading-relaxed">
                        {{ $slide['subtext'] }}
                    </p>
                    <a href="{{ route('home', ['category' => $slide['category']]) }}#shop-all" class="bg-[#566d46] text-white px-8 py-4 rounded-full font-bold hover:bg-[#455838] transition shadow-lg inline-block text-center min-w-[200px]">
                        {{ $slide['button_text'] }}
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex space-x-3">
            @for ($i = 0; $i < count($sliderSlides); $i++)
            <button @click="activeSlide = {{ $i }}"
                    :class="activeSlide === {{ $i }} ? 'bg-[#d97d43] w-8' : 'bg-white/50 hover:bg-white/80 w-3'"
                    class="h-3 rounded-full transition-all duration-300"></button>
            @endfor
        </div>

        <button @click="activeSlide = (activeSlide - 1 + totalSlides) % totalSlides" class="absolute left-6 top-1/2 -translate-y-1/2 z-20 bg-black/20 p-3 rounded-full text-white hover:bg-black/40 transition-all opacity-0 group-hover:opacity-100 backdrop-blur-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button @click="activeSlide = (activeSlide + 1) % totalSlides" class="absolute right-6 top-1/2 -translate-y-1/2 z-20 bg-black/20 p-3 rounded-full text-white hover:bg-black/40 transition-all opacity-0 group-hover:opacity-100 backdrop-blur-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>
        
    </div>
    @endif

    <main class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex-grow" id="shop-all">
        
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-3xl font-bold text-[#4a362c]">Featured Products</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($products as $product)
                <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col relative">
                    
                    <div class="absolute top-3 left-3 flex flex-col gap-2 z-30">
                        @if(!empty($product->discount_price) && $product->discount_price < $product->price)
                            <div class="bg-[#d97d43] text-white text-[10px] font-black uppercase tracking-widest px-2 py-1 rounded shadow-sm">
                                ON OFFER
                            </div>
                        @endif
                        
                        @if($product->is_new)
                            <div class="bg-[#566d46] text-white text-[10px] font-black uppercase tracking-widest px-2 py-1 rounded shadow-sm">
                                NEW
                            </div>
                        @endif

                        @if(!$product->inStock())
                            <div class="bg-red-600 text-white text-[10px] font-black uppercase tracking-widest px-2 py-1 rounded shadow-sm">
                                OUT OF STOCK
                            </div>
                        @endif
                    </div>
                    
                    <div class="relative h-64 bg-gray-50 overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-500 {{ !$product->inStock() ? 'opacity-60 grayscale' : '' }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-[2px] z-20">
                            @if($product->inStock())
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-white text-gray-900 w-12 h-12 rounded-full flex items-center justify-center hover:bg-[#566d46] hover:text-white transition shadow-lg transform hover:scale-110" title="Add to Cart">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </button>
                                </form>
                            @else
                                <button type="button" disabled class="bg-gray-200 text-gray-400 w-12 h-12 rounded-full flex items-center justify-center cursor-not-allowed shadow-lg" title="Out of Stock">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </button>
                            @endif
                            <a href="{{ route('products.show', $product->slug) }}" class="bg-white text-gray-900 w-12 h-12 rounded-full flex items-center justify-center hover:bg-[#d97d43] hover:text-white transition shadow-lg transform hover:scale-110" title="View Details">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-gray-500 mb-1 uppercase tracking-wider font-bold">
                                {{ $product->category->name ?? 'Furniture' }}
                            </p>
                            <h3 class="font-bold text-[#4a362c] text-lg leading-tight mb-2 truncate group-hover:text-[#566d46] transition">
                                <a href="{{ route('products.show', $product->slug) }}" class="{{ !$product->inStock() ? 'text-gray-400 line-through' : '' }}">{{ $product->name }}</a>
                            </h3>
                            
                            @php
                                $avgRating = $product->reviews ? $product->reviews->avg('rating') : 0;
                                $reviewCount = $product->reviews ? $product->reviews->count() : 0;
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
                        
                        <div class="font-black text-xl text-[#4a362c] {{ !$product->inStock() ? 'text-gray-400' : '' }}">
                            @if(!empty($product->discount_price) && $product->discount_price < $product->price)
                                <span class="text-sm text-gray-400 line-through mr-1 font-semibold">Ksh {{ number_format($product->price) }}</span>
                                <span class="text-[#d97d43]">Ksh {{ number_format($product->discount_price) }}</span>
                            @else
                                Ksh {{ number_format($product->price) }}
                            @endif
                        </div>
                        
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <div class="text-gray-300 text-6xl mb-4">🪑</div>
                    <h3 class="text-xl font-bold text-gray-900">No furniture found.</h3>
                    <p class="text-gray-500 mt-2">Check back soon!</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </main>

    <footer class="bg-[#4a362c] text-white mt-auto border-t-[4px] border-[#566d46] relative overflow-hidden">
        <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>
        
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-8">
                
                <div class="lg:col-span-4 flex flex-col">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-6 group inline-block">
                        <div class="bg-white p-1.5 rounded-lg shadow-sm group-hover:scale-105 transition-transform">
                            <img src="{{ asset('images/logo.png') }}" alt="Seremala Hodari Logo" class="w-8 h-8 object-cover rounded-md">
                        </div>
                        <span class="text-2xl font-black tracking-tight text-white">Seremala Hodari</span>
                    </a>
                    <p class="text-gray-300 text-sm leading-relaxed mb-8 max-w-sm">
                        Master craftsmanship from Nairobi to your home. We blend authentic Kenyan woodworking traditions with contemporary, sustainable design to create furniture that lasts generations.
                    </p>
                    
                    <div class="flex items-center gap-4 mt-auto">
                        <a href="https://www.facebook.com/share/1AfyVCjBu1/" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-[#3a2a22] flex items-center justify-center text-gray-400 hover:bg-[#d97d43] hover:text-white transition-all duration-300 transform hover:-translate-y-1 shadow-md">
                            <span class="sr-only">Facebook</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" /></svg>
                        </a>
                        <a href="https://www.instagram.com/at_jimmyy?igsh=MWViNWtnbnN4OGYycw==" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-[#3a2a22] flex items-center justify-center text-gray-400 hover:bg-[#d97d43] hover:text-white transition-all duration-300 transform hover:-translate-y-1 shadow-md">
                            <span class="sr-only">Instagram</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                        </a>
                        <a href="https://x.com/dopebwoy9288" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-[#3a2a22] flex items-center justify-center text-gray-400 hover:bg-[#d97d43] hover:text-white transition-all duration-300 transform hover:-translate-y-1 shadow-md">
                            <span class="sr-only">X (Twitter)</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" /></svg>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400 mb-6">Shop</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('home', ['category' => 'Living Room']) }}" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#566d46] opacity-0 transition-opacity"></span> Living Room</a></li>
                        <li><a href="{{ route('home', ['category' => 'Bedroom']) }}" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#566d46] opacity-0 transition-opacity"></span> Bedroom</a></li>
                        <li><a href="{{ route('home', ['category' => 'Office Space']) }}" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#566d46] opacity-0 transition-opacity"></span> Office Space</a></li>
                        <li><a href="{{ route('home', ['category' => 'Dining']) }}" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#566d46] opacity-0 transition-opacity"></span> Dining</a></li>
                        <li><a href="{{ route('home') }}" class="text-[#d97d43] font-semibold hover:text-white hover:pl-2 transition-all duration-300 flex items-center gap-2">Sale & Offers</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400 mb-6">Support</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('messages.index') }}" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300">Contact Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300">Shipping & Returns</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300">Track Your Order</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300">Furniture Care</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#d97d43] hover:pl-2 transition-all duration-300">FAQ</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400 mb-6">Stay Inspired</h3>
                    <p class="text-gray-300 text-sm mb-4">Subscribe to our newsletter for exclusive offers, new arrivals, and interior design tips.</p>
                    
                    <form class="mb-8 relative flex">
                        <input type="email" placeholder="Enter your email address" class="w-full bg-[#3a2a22] border border-[#5a463c] text-white placeholder-gray-500 text-sm rounded-l-lg focus:ring-[#566d46] focus:border-[#566d46] py-3 px-4 outline-none transition-colors" required>
                        <button type="submit" class="bg-[#566d46] hover:bg-[#455838] text-white px-6 font-bold rounded-r-lg transition-colors shadow-md flex-shrink-0">
                            Subscribe
                        </button>
                    </form>

                    <div class="bg-[#3a2a22] rounded-xl p-4 border border-[#5a463c] flex items-center gap-4">
                        <div class="bg-[#4a362c] p-3 rounded-full text-[#d97d43]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Need Help?</p>
                            <a href="tel:+254700000000" class="text-lg font-bold text-white hover:text-[#d97d43] transition-colors">+254 700 000 000</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-[#5a463c] bg-[#3a2a22]">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    
                    <div class="text-gray-400 text-sm text-center md:text-left">
                        &copy; {{ date('Y') }} Seremala Hodari Furnitures. All rights reserved.
                    </div>
                    
                    <div class="flex items-center gap-3 opacity-60 grayscale hover:grayscale-0 transition-all duration-500">
                        <span class="text-xs font-bold text-gray-500 mr-2 uppercase tracking-wider">Secure Payment</span>
                        <div class="bg-green-700 text-white text-[10px] font-black px-2 py-1 rounded shadow-sm">M-PESA</div>
                        <div class="w-10 h-6 bg-gray-200 rounded flex items-center justify-center text-[#1a1f71] font-black text-xs italic">VISA</div>
                        <div class="w-10 h-6 bg-gray-200 rounded flex items-center justify-center">
                            <div class="flex -space-x-2">
                                <div class="w-3 h-3 rounded-full bg-red-500 mix-blend-multiply"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500 mix-blend-multiply"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-6 text-sm text-gray-400">
                        <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>