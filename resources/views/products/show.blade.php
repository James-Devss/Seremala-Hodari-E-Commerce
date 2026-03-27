<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} - Seremala Hodari</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 font-sans">
    
    @if (session('success'))
        <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-[100] w-full max-w-md px-4">
            <div class="bg-[#566d46] text-white px-6 py-4 rounded-xl shadow-2xl flex items-center justify-between animate-bounce">
                <span class="font-bold">{{ session('success') }}</span>
                <button onclick="this.parentElement.style.display='none'" class="text-white hover:text-gray-200 text-xl leading-none">&times;</button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-[100] w-full max-w-md px-4">
            <div class="bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center justify-between animate-bounce">
                <span class="font-bold">{{ session('error') }}</span>
                <button onclick="this.parentElement.style.display='none'" class="text-white hover:text-gray-200 text-xl leading-none">&times;</button>
            </div>
        </div>
    @endif

    <nav class="bg-white border-b border-gray-200 shadow-sm py-4">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-gray-800 font-bold text-sm lg:text-base hover:text-blue-600 transition">
                ← Back to Shop
            </a>
            <a href="{{ route('home') }}" class="text-gray-400 text-xs lg:text-sm truncate ml-4">Home / Products / {{ $product->name }}</a>
        </div>
    </nav>

    <main class="py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-lg rounded-2xl border border-gray-100 flex flex-col md:flex-row lg:max-h-[550px] overflow-hidden">
                
                <div id="image-container" class="relative w-full md:w-1/2 h-[350px] md:h-auto bg-gray-50 flex overflow-hidden group select-none">
                    @if($product->image)
                        <img id="product-image" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-300 origin-center" title="Click to view full image">
                        
                        <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-md shadow-xl rounded-xl flex items-center p-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                            <button type="button" id="zoom-out" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-200 rounded-lg transition disabled:opacity-30 disabled:cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                            </button>
                            <span id="zoom-level" class="w-14 text-center text-xs font-black text-gray-800">100%</span>
                            <button type="button" id="zoom-in" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-200 rounded-lg transition disabled:opacity-30 disabled:cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                        <div id="pan-hint" class="absolute top-4 left-4 bg-black/60 text-white text-[10px] font-bold px-2 py-1 rounded-md opacity-0 transition-opacity duration-300 pointer-events-none backdrop-blur-sm z-20">
                            Click & Drag
                        </div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 gap-2">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="font-medium text-sm">No Image Available</span>
                        </div>
                    @endif
                </div>

                <div class="w-full md:w-1/2 p-6 lg:p-10 flex flex-col justify-center overflow-y-auto">
                    <div class="uppercase tracking-wide text-xs text-blue-600 font-bold mb-1">In Stock</div>
                    <h1 class="text-2xl lg:text-3xl font-extrabold text-gray-900 mb-2 leading-tight">{{ $product->name }}</h1>
                    
                    @php
                        $avgRating = $product->reviews->avg('rating') ?? 0;
                        $reviewCount = $product->reviews->count();
                    @endphp
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                        @endfor
                        <span class="text-xs font-bold text-gray-500 ml-2">({{ $reviewCount }} Reviews)</span>
                    </div>

                    <div class="text-2xl lg:text-3xl text-[#4a362c] font-black mb-4">
                        Ksh {{ number_format($product->price) }}
                    </div>

                    <p class="text-gray-600 text-sm lg:text-base mb-6 leading-relaxed border-b border-gray-100 pb-6">
                        {{ $product->description }}
                    </p>

                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-100 mt-2">
                        @if($product->stock_quantity > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" onsubmit="return handleInstantCheckout(event, this)">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" id="place-order-btn" class="w-full bg-[#566d46] text-white px-6 py-4 rounded-xl font-bold text-lg hover:bg-[#455838] transition shadow-lg shadow-[#566d46]/20 flex justify-center items-center gap-2 transform hover:-translate-y-0.5">
                                    <span>Place Order</span>
                                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            </form>
                        @else
                            <button type="button" onclick="alert('Sorry this product is currently out of stock.');" class="w-full bg-gray-200 text-gray-500 px-6 py-4 rounded-xl font-bold text-lg cursor-not-allowed flex justify-center items-center gap-2 border border-gray-300">
                                <span>Place Order</span>
                                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                            <p class="text-red-500 text-sm font-semibold mt-3 text-center">Currently Unavailable</p>
                        @endif
                        
                        <div class="mt-4 flex items-center justify-center gap-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center gap-1"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Secure Checkout</span>
                            <span class="flex items-center gap-1"><svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> Pay on Delivery</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mt-12 lg:mt-16 border-t border-gray-200 pt-8 lg:pt-10">
                <h3 class="text-xl lg:text-2xl font-black text-[#4a362c] mb-6">Customer Reviews</h3>

                @auth
                    @php
                        $eligibleOrder = null;
                        $alreadyReviewed = false;

                        // FIXED: STRICTLY check for delivered status only!
                        $eligibleOrder = \App\Models\Order::where('user_id', Auth::id())
                            ->whereIn('status', ['delivered', 'Delivered'])
                            ->whereHas('orderItems', function($q) use ($product) {
                                $q->where('product_id', $product->id);
                            })
                            ->latest()
                            ->first();
                            
                        if ($eligibleOrder) {
                            $alreadyReviewed = \App\Models\Review::where('user_id', Auth::id())
                                ->where('product_id', $product->id)
                                ->where('order_id', $eligibleOrder->id)
                                ->exists();
                        }
                    @endphp

                    @if($eligibleOrder && !$alreadyReviewed)
                        <div class="bg-white border border-gray-200 p-6 rounded-2xl mb-8 shadow-sm">
                            <h4 class="font-bold text-[#4a362c] mb-4 text-lg">Write a Review</h4>
                            <form action="{{ route('reviews.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="order_id" value="{{ $eligibleOrder->id }}">
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Rating</label>
                                    <select name="rating" required class="w-full md:w-48 rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20 bg-gray-50">
                                        <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                        <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                        <option value="3">⭐⭐⭐ (3/5)</option>
                                        <option value="2">⭐⭐ (2/5)</option>
                                        <option value="1">⭐ (1/5)</option>
                                    </select>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Review Comment</label>
                                    <textarea name="comment" rows="3" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20 bg-gray-50" placeholder="Tell us what you think about this product..."></textarea>
                                </div>
                                
                                <button type="submit" class="bg-[#566d46] text-white px-6 py-2.5 rounded-xl font-bold hover:bg-[#455838] transition shadow-sm">
                                    Submit Review
                                </button>
                            </form>
                        </div>
                    @elseif(!$eligibleOrder)
                        <div class="bg-gray-50 border border-gray-100 p-6 rounded-2xl text-center text-gray-500 text-sm font-medium mb-8">
                            <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7a4 4 0 00-8 0v4h8z"></path></svg>
                            You can only review this product after you have purchased and received it.
                        </div>
                    @endif
                @else
                    <div class="bg-gray-50 border border-gray-100 p-6 rounded-2xl text-center text-gray-500 text-sm font-medium mb-8">
                        Please <a href="{{ route('login') }}" class="text-[#566d46] hover:text-[#d97d43] font-bold transition">Log in</a> to leave a review.
                    </div>
                @endauth
                @if($product->reviews->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                        @foreach($product->reviews as $review)
                            <div class="bg-white rounded-2xl p-5 lg:p-6 border border-gray-100 shadow-sm hover:shadow-md transition">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 lg:w-10 lg:h-10 rounded-full bg-[#566d46] text-white flex items-center justify-center font-bold text-sm lg:text-base shadow-inner">
                                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-xs lg:text-sm">{{ $review->user->name ?? 'Anonymous' }}</h4>
                                            <p class="text-[9px] lg:text-[10px] text-gray-500 font-semibold uppercase tracking-wider">{{ $review->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-0.5 lg:gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        @endfor
                                    </div>
                                </div>
                                @if($review->comment)
                                    <p class="text-gray-700 text-xs lg:text-sm leading-relaxed">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 bg-white rounded-2xl border border-gray-200 border-dashed">
                        <div class="text-4xl lg:text-5xl mb-2 opacity-30">⭐</div>
                        <p class="text-gray-600 font-bold text-base lg:text-lg">No reviews yet.</p>
                        <p class="text-xs lg:text-sm text-gray-400 mt-1">Be the first to review this product after purchasing!</p>
                    </div>
                @endif
            </div>

        </div>
    </main>

    @if($product->image)
        <div id="image-lightbox" class="fixed inset-0 z-[100] bg-black/95 backdrop-blur-sm hidden flex-col items-center justify-center opacity-0 transition-opacity duration-300">
            <button onclick="closeLightbox()" class="absolute top-6 right-6 text-white/50 hover:text-white transition p-2 bg-black/20 rounded-full">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-w-[90vw] max-h-[85vh] object-contain cursor-zoom-out drop-shadow-2xl" onclick="closeLightbox()">
            <p class="absolute bottom-6 text-white/40 text-xs font-bold tracking-widest uppercase">Click image to close</p>
        </div>
    @endif

    <script>
        // Instant Checkout Logic
        function handleInstantCheckout(event, form) {
            event.preventDefault(); 
            
            const btn = document.getElementById('place-order-btn');
            
            // Show loading state
            btn.innerHTML = `<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> <span>Processing...</span>`;
            btn.disabled = true;

            // Submit cart addition silently
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(() => {
                window.location.href = "{{ route('checkout.index') }}";
            }).catch(error => {
                console.error('Checkout error:', error);
                window.location.href = "{{ route('cart.index') }}"; 
            });
            
            return false;
        }

        // Image Zoom Logic
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('image-container');
            const img = document.getElementById('product-image');
            const btnZoomIn = document.getElementById('zoom-in');
            const btnZoomOut = document.getElementById('zoom-out');
            const zoomLevelText = document.getElementById('zoom-level');
            const panHint = document.getElementById('pan-hint');
            const lightbox = document.getElementById('image-lightbox');

            if (!img || !container) return;

            let scale = 1;
            let panning = false;
            let isDragging = false;
            let pointX = 0;
            let pointY = 0;
            let startX = 0;
            let startY = 0;

            function setTransform() {
                if (scale === 1) {
                    pointX = 0;
                    pointY = 0;
                    img.style.cursor = 'zoom-in'; 
                    panHint.classList.remove('opacity-100');
                } else {
                    img.style.cursor = 'grab'; 
                    panHint.classList.add('opacity-100');
                }
                
                img.style.transform = `translate(${pointX}px, ${pointY}px) scale(${scale})`;
                zoomLevelText.innerText = Math.round(scale * 100) + '%';
                
                btnZoomOut.disabled = scale <= 1;
                btnZoomIn.disabled = scale >= 3;
            }

            btnZoomIn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation(); 
                if (scale < 3) {
                    scale += 0.25;
                    setTransform();
                }
            });

            btnZoomOut.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                if (scale > 1) {
                    scale -= 0.25;
                    setTransform();
                }
            });

            container.addEventListener('dblclick', () => {
                scale = 1;
                setTransform();
            });

            container.addEventListener('mousedown', (e) => {
                if (e.target.closest('#zoom-in') || e.target.closest('#zoom-out')) return;
                
                isDragging = false; 
                
                if (scale > 1) {
                    e.preventDefault();
                    panning = true;
                    startX = e.clientX - pointX;
                    startY = e.clientY - pointY;
                    img.style.cursor = 'grabbing';
                    img.style.transition = 'none'; 
                }
            });

            window.addEventListener('mouseup', () => {
                if (panning) {
                    panning = false;
                    img.style.cursor = 'grab';
                    img.style.transition = 'transform 0.3s ease-out'; 
                }
            });

            window.addEventListener('mousemove', (e) => {
                if (!panning) return;
                isDragging = true; 
                pointX = e.clientX - startX;
                pointY = e.clientY - startY;
                setTransform();
            });

            container.addEventListener('click', (e) => {
                if (e.target.closest('#zoom-in') || e.target.closest('#zoom-out')) return;
                if (scale > 1 || isDragging) return;
                
                if(lightbox) {
                    lightbox.classList.remove('hidden');
                    setTimeout(() => lightbox.classList.remove('opacity-0'), 10);
                }
            });

            window.closeLightbox = function() {
                if(lightbox) {
                    lightbox.classList.add('opacity-0');
                    setTimeout(() => lightbox.classList.add('hidden'), 300);
                }
            };
            
            setTransform();
        });
    </script>
</body>
</html>