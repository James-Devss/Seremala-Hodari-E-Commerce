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
                                                    <p class="text-xs text-gray-500">Qty: {{ $details['quantity'] }} × {{ $systemCurrency ?? 'Ksh' }} {{ number_format($details['price']) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-b-2xl border-t border-gray-100">
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-sm text-gray-600 font-bold">Subtotal:</span>
                                            <span class="text-lg font-black text-[#566d46]">{{ $systemCurrency ?? 'Ksh' }} {{ number_format($subtotal) }}</span>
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
                <a href="{{ route('home') }}" class="hover:text-[#566d46] transition {{ !request('category') ? 'text-[#566d46] border-b-2 border-[#566d46] py-3' : '' }}">Shop All</a>
                
                @php
                    $navCategories = \App\Models\Category::orderBy('name', 'asc')->get();
                @endphp

                @foreach($navCategories as $navCategory)
                    <a href="{{ route('home', ['category' => $navCategory->name]) }}" 
                       class="hover:text-[#566d46] transition {{ request('category') == $navCategory->name ? 'text-[#566d46] border-b-2 border-[#566d46] py-3' : '' }}">
                        {{ $navCategory->name }}
                    </a>
                @endforeach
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
         class="relative bg-gray-900 w-full aspect-video max-h-[650px] overflow-hidden group">
        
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
                
                <img src="{{ $slide['image'] }}" alt="{{ $slide['category'] }} Collection" class="absolute inset-0 w-full h-full object-cover opacity-80
                    @if($slide['category'] == 'Dining') object-bottom 
                    @elseif($slide['category'] == 'Living Room') object-top 
                    @else object-center 
                    @endif">
                
                <div class="absolute inset-0 bg-gradient-to-r from-black/50 to-transparent z-10"></div>
                
            </div>
            @endforeach
        </div>
        
        <div class="relative z-20 max-w-[1400px] mx-auto px-4 w-full flex items-center h-full">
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

        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-30 flex space-x-3">
            @for ($i = 0; $i < count($sliderSlides); $i++)
            <button @click="activeSlide = {{ $i }}"
                    :class="activeSlide === {{ $i }} ? 'bg-[#d97d43] w-8' : 'bg-white/50 hover:bg-white/80 w-3'"
                    class="h-3 rounded-full transition-all duration-300"></button>
            @endfor
        </div>

        <button @click="activeSlide = (activeSlide - 1 + totalSlides) % totalSlides" class="absolute left-6 top-1/2 -translate-y-1/2 z-30 bg-black/20 p-3 rounded-full text-white hover:bg-black/40 transition-all opacity-0 group-hover:opacity-100 backdrop-blur-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button @click="activeSlide = (activeSlide + 1) % totalSlides" class="absolute right-6 top-1/2 -translate-y-1/2 z-30 bg-black/20 p-3 rounded-full text-white hover:bg-black/40 transition-all opacity-0 group-hover:opacity-100 backdrop-blur-sm">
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
                                <span class="text-sm text-gray-400 line-through mr-1 font-semibold">{{ $systemCurrency ?? 'Ksh' }} {{ number_format($product->price) }}</span>
                                <span class="text-[#d97d43]">{{ $systemCurrency ?? 'Ksh' }} {{ number_format($product->discount_price) }}</span>
                            @else
                                {{ $systemCurrency ?? 'Ksh' }} {{ number_format($product->price) }}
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

    @include('layouts.footer')
    
</body>
</html>