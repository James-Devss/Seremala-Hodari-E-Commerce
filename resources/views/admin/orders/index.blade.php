<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Orders') }}
            </h2>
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Order ID & Date</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Total Amount</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($orders as $order)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">#{{ substr($order->order_number ?? $order->id, -6) }}</div>
                                        <div class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $order->user->name ?? 'Guest' }}</div>
                                        <div class="text-xs text-gray-500">{{ $order->user->email ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                        Ksh {{ number_format($order->total_amount) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            
                                            @php
                                                $status = strtolower($order->status);
                                                $colorClass = 'bg-gray-100 text-gray-600';
                                                
                                                if($status === 'pending') $colorClass = 'bg-yellow-400 text-white';
                                                
                                                // Exactly checking for "to be shipped"
                                                if($status === 'to be shipped') $colorClass = 'bg-blue-400 text-white';
                                                
                                                if($status === 'shipped' || $status === 'completed') $colorClass = 'bg-green-500 text-white';
                                                if($status === 'cancelled' || $status === 'failed') $colorClass = 'bg-red-500 text-white';
                                            @endphp

                                            <select name="status" onchange="this.form.submit()" class="text-xs font-bold tracking-wider uppercase rounded-full px-3 py-1.5 cursor-pointer border-none outline-none appearance-none text-center shadow-sm {{ $colorClass }}">
                                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                
                                                <option value="To be shipped" {{ $status == 'to be shipped' ? 'selected' : '' }}>To be shipped</option>
                                                
                                                <option value="shipped" {{ $status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-[#566d46] hover:text-[#455838] font-bold bg-[#eef3ea] px-3 py-1.5 rounded-lg transition">View Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        <p class="text-lg font-medium">No orders have been placed yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>