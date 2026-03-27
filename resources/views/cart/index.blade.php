<x-app-layout>
    <div class="py-12 bg-[#faf9f6] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-black text-[#1a202e] mb-8">Shopping Cart</h1>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 shadow-sm">
                    <strong class="font-bold">{{ session('error') }}</strong>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8">
                
                <div class="flex-1 space-y-4">
                    @if(session('cart') && count(session('cart')) > 0)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            @php $subtotal = 0; @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $subtotal += $details['price'] * $details['quantity']; @endphp
                                <div class="flex items-center justify-between border-b border-gray-50 pb-4 mb-4 last:border-0 last:pb-0 last:mb-0">
                                    <div class="flex items-center gap-4">
                                        @if(isset($details['image']) && $details['image'])
                                            <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" class="w-20 h-20 object-cover rounded-lg bg-gray-50">
                                        @else
                                            <div class="w-20 h-20 bg-gray-50 flex items-center justify-center text-xs text-gray-400 rounded-lg">No Image</div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $details['name'] }}</h3>
                                            <p class="text-sm text-gray-500">Ksh {{ number_format($details['price']) }} x {{ $details['quantity'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-black text-gray-900 mb-2">Ksh {{ number_format($details['price'] * $details['quantity']) }}</p>
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 flex items-center gap-1 justify-end w-full">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end">
                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-sm text-gray-500 hover:text-gray-800 transition">Empty Entire Cart</button>
                            </form>
                        </div>
                    @else
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                            <p class="text-gray-500 text-lg">Your cart is currently empty.</p>
                            <a href="{{ route('home') }}" class="mt-4 inline-block text-[#566d46] font-bold hover:underline">Continue Shopping</a>
                        </div>
                    @endif
                </div>

                @if(session('cart') && count(session('cart')) > 0)
                    <div class="w-full lg:w-96 shrink-0">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900 mb-6">Order Summary</h2>

                            <div class="space-y-4 text-sm text-gray-600 mb-6 border-b border-gray-100 pb-6">
                                <div class="flex justify-between">
                                    <span>Subtotal</span>
                                    <span>Ksh {{ number_format($subtotal) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Delivery</span>
                                    <span class="text-green-600">Calculated at Checkout</span>
                                </div>
                            </div>

                            <div class="flex justify-between items-center mb-6">
                                <span class="text-lg font-bold text-gray-900">Total</span>
                                <span class="text-xl font-black text-gray-900">Ksh {{ number_format($subtotal) }}</span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="w-full block text-center bg-[#2563eb] text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                                Proceed to Checkout &rarr;
                            </a>
                            
                            <p class="text-xs text-gray-400 text-center mt-3">Payment Method: M-Pesa / Card on next step</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>