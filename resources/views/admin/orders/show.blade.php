<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-900 transition font-medium text-sm">&larr; Back to Orders</a>
                <h2 class="font-bold text-xl text-gray-800 leading-tight border-l-2 border-gray-300 pl-4">
                    Order Details: <span class="text-[#566d46]">#{{ substr($order->order_number ?? $order->id, -6) }}</span>
                </h2>
            </div>
            
            @php
                $status = strtolower($order->status);
                $badgeClass = 'bg-gray-100 text-gray-800';
                if($status === 'pending') $badgeClass = 'bg-yellow-100 text-yellow-800';
                if($status === 'to be shipped') $badgeClass = 'bg-blue-100 text-blue-800';
                if($status === 'shipped' || $status === 'completed') $badgeClass = 'bg-green-100 text-green-800';
                if($status === 'cancelled' || $status === 'failed') $badgeClass = 'bg-red-100 text-red-800';
            @endphp
            <span class="px-4 py-1.5 rounded-full text-sm font-bold uppercase tracking-widest {{ $badgeClass }}">
                {{ $order->status }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div id="success-alert" class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex justify-between items-center transition-opacity duration-500">
                    <span class="font-semibold">{{ session('success') }}</span>
                    <button onclick="document.getElementById('success-alert').style.display='none'" class="text-green-700 hover:text-green-900 text-lg font-bold outline-none">&times;</button>
                </div>
                <script>
                    setTimeout(() => {
                        let alertBox = document.getElementById('success-alert');
                        if (alertBox) {
                            alertBox.style.opacity = '0';
                            setTimeout(() => alertBox.style.display = 'none', 500);
                        }
                    }, 4000);
                </script>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                            <h3 class="font-bold text-[#4a362c] text-lg flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Customer & Delivery Info
                            </h3>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Customer</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $order->user->name ?? 'Guest User' }}</p>
                                <p class="text-sm text-gray-600 mt-1 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    {{ $order->user->email ?? 'N/A' }}
                                </p>
                                <p class="text-sm text-gray-600 mt-1 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    {{ $order->phone_number ?? 'Not Provided' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Delivery Address</p>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-sm text-gray-800 font-medium leading-relaxed flex items-start gap-3">
                                    <svg class="w-5 h-5 text-[#d97d43] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>{{ $order->shipping_address ?? 'No address provided' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-[#4a362c] text-lg flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"></path></svg>
                                Order Summary
                            </h3>
                            <span class="text-sm text-gray-500 font-medium">{{ $order->created_at->format('F d, Y - h:i A') }}</span>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                <span class="text-gray-600 font-medium">Payment Method</span>
                                <span class="font-bold text-gray-900">{{ $order->payment_method ?? 'Not Selected' }}</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                <span class="text-gray-600 font-medium">Subtotal</span>
                                <span class="font-bold text-gray-900">Ksh {{ number_format($order->total_amount) }}</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                <span class="text-gray-600 font-medium">Delivery Fee</span>
                                <span class="font-bold text-green-600">Free</span>
                            </div>
                            <div class="flex justify-between items-center py-4 mt-2 bg-gray-50 px-4 rounded-xl border border-gray-200">
                                <span class="text-gray-900 font-black text-lg">Total Paid</span>
                                <span class="font-black text-[#566d46] text-2xl">Ksh {{ number_format($order->total_amount) }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="space-y-8">
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-[#4a362c] mb-4 border-b border-gray-100 pb-3">Update Order Status</h3>
                        
                        <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Current Status</label>
                                <select name="status" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20 shadow-sm font-bold text-gray-800">
                                    <option value="pending" {{ strtolower($order->status) == 'pending' ? 'selected' : '' }}>🕒 Pending</option>
                                    <option value="To be shipped" {{ strtolower($order->status) == 'to be shipped' ? 'selected' : '' }}>📦 To be shipped</option>
                                    <option value="shipped" {{ strtolower($order->status) == 'shipped' ? 'selected' : '' }}>🚚 Shipped</option>
                                    <option value="completed" {{ strtolower($order->status) == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                                    <option value="cancelled" {{ strtolower($order->status) == 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-[#566d46] text-white font-bold py-3 rounded-xl hover:bg-[#455838] transition shadow-md">
                                Update Status
                            </button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-[#4a362c] mb-4 border-b border-gray-100 pb-3">Quick Actions</h3>
                        <div class="space-y-3">
                            <a href="mailto:{{ $order->user->email ?? '' }}" class="flex items-center justify-center gap-2 w-full bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold py-3 rounded-xl border border-gray-200 transition">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                Email Customer
                            </a>
                            <a href="tel:{{ $order->phone_number ?? '' }}" class="flex items-center justify-center gap-2 w-full bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold py-3 rounded-xl border border-gray-200 transition">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                Call Customer
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>