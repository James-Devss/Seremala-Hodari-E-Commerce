<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-900 transition">&larr; Back to Users</a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Customer Profile: {{ $user->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1 space-y-6">
                    
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center gap-4 mb-6 border-b border-gray-100 pb-6">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 flex items-center justify-center font-bold text-xl text-white shadow-inner shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-xl text-gray-900">{{ $user->name }}</h3>
                                <span class="inline-flex items-center gap-1.5 py-1 px-2 rounded-md text-xs font-bold bg-green-50 text-green-700 mt-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active Account
                                </span>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm">
                            <div>
                                <p class="text-gray-400 font-semibold text-xs uppercase tracking-wider mb-1">Email Address</p>
                                <p class="font-medium text-gray-800 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <a href="mailto:{{ $user->email }}" class="hover:text-blue-600 transition">{{ $user->email }}</a>
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-400 font-semibold text-xs uppercase tracking-wider mb-1">Phone Number</p>
                                <p class="font-medium text-gray-800 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    {{ $user->phone ?? 'Not provided' }}
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-2">
                                <div>
                                    <p class="text-gray-400 font-semibold text-xs uppercase tracking-wider mb-1">Registered</p>
                                    <p class="font-medium text-gray-800">{{ $user->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-semibold text-xs uppercase tracking-wider mb-1">Last Updated</p>
                                    <p class="font-medium text-gray-800">{{ $user->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 text-lg mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#d97d43]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Default Address
                        </h3>
                        
                        @if($user->address)
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-sm">
                                <div class="mb-3">
                                    @if(str_starts_with($user->address, 'Pickup Station:'))
                                        <span class="bg-[#d97d43] text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">Pickup Station</span>
                                    @else
                                        <span class="bg-[#566d46] text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">Door Delivery</span>
                                    @endif
                                </div>
                                <p class="font-bold text-gray-800 mb-1 leading-relaxed">{{ $user->address }}</p>
                                @if($user->city)
                                    <p class="text-gray-600 font-medium">{{ $user->city }} County</p>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-6 text-gray-400 bg-gray-50 rounded-xl border border-gray-100 border-dashed">
                                <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                <p class="text-sm font-medium">No default address saved.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center relative overflow-hidden">
                            <p class="text-gray-500 font-bold text-xs uppercase tracking-wider mb-1 z-10">Total Spend</p>
                            <p class="text-3xl font-black text-gray-900 z-10">Ksh {{ number_format($totalSpend) }}</p>
                            <svg class="absolute -bottom-4 -right-4 w-24 h-24 text-emerald-50 opacity-50" fill="currentColor" viewBox="0 0 20 20"><path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center relative overflow-hidden">
                            <p class="text-gray-500 font-bold text-xs uppercase tracking-wider mb-1 z-10">Successful Orders</p>
                            <p class="text-3xl font-black text-gray-900 z-10">{{ $totalOrders }}</p>
                            <svg class="absolute -bottom-4 -right-4 w-24 h-24 text-blue-50 opacity-50" fill="currentColor" viewBox="0 0 20 20"><path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-gray-900 text-lg">Order History</h3>
                            <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-1 rounded">{{ $user->orders->count() }} Total</span>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-700">
                                <thead class="bg-gray-50/50 text-gray-500 uppercase text-xs font-semibold">
                                    <tr>
                                        <th class="px-6 py-4 tracking-wider">Order Number</th>
                                        <th class="px-6 py-4 tracking-wider">Date</th>
                                        <th class="px-6 py-4 tracking-wider text-right">Amount</th>
                                        <th class="px-6 py-4 tracking-wider text-center">Status</th>
                                        <th class="px-6 py-4 tracking-wider text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($user->orders as $order)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 font-bold text-gray-900">#{{ substr($order->order_number, 4) }}</td>
                                            <td class="px-6 py-4">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 font-bold text-right">Ksh {{ number_format($order->total_amount) }}</td>
                                            <td class="px-6 py-4 text-center">
                                                @php
                                                    $status = strtolower($order->status);
                                                    $colorClass = 'bg-gray-100 text-gray-800';
                                                    if($status === 'pending') $colorClass = 'bg-yellow-50 text-yellow-700';
                                                    if($status === 'completed' || $status === 'shipped') $colorClass = 'bg-blue-50 text-blue-700';
                                                    if($status === 'delivered') $colorClass = 'bg-green-50 text-green-700';
                                                    if($status === 'cancelled' || $status === 'failed') $colorClass = 'bg-red-50 text-red-700';
                                                @endphp
                                                <span class="{{ $colorClass }} px-3 py-1 rounded text-[10px] font-black uppercase tracking-widest">
                                                    {{ $order->status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold text-xs transition">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                                <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                                This customer hasn't placed any orders yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>