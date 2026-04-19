<x-app-layout>
    @if(session('success'))
        <div id="flash-success" class="fixed top-6 left-1/2 transform -translate-x-1/2 z-[200] w-full max-w-md px-4 transition-all duration-500 ease-in-out">
            <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-3 rounded-lg shadow-lg flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    <span class="block sm:inline font-semibold text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="dismissAlert('flash-success')" class="text-green-700 hover:text-green-900 text-xl leading-none ml-4 transition">&times;</button>
            </div>
        </div>
        <script>setTimeout(() => dismissAlert('flash-success'), 4000);</script>
    @endif

    @if(session('error'))
        <div id="flash-error" class="fixed top-6 left-1/2 transform -translate-x-1/2 z-[200] w-full max-w-md px-4 transition-all duration-500 ease-in-out">
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-lg shadow-lg flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="block sm:inline font-semibold text-sm">{{ session('error') }}</span>
                </div>
                <button onclick="dismissAlert('flash-error')" class="text-red-700 hover:text-red-900 text-xl leading-none ml-4 transition">&times;</button>
            </div>
        </div>
        <script>setTimeout(() => dismissAlert('flash-error'), 4000);</script>
    @endif

    <div class="bg-[#fcfbf9] min-h-screen pb-12">
        <div class="bg-[#4e633d] text-white pt-12 pb-24 px-4 sm:px-6 lg:px-8 relative overflow-hidden" style="border-bottom-left-radius: 4rem; border-bottom-right-radius: 4rem;">
            <div class="max-w-7xl mx-auto relative z-10">
                @if (Auth::user()->created_at->gt(now()->subMinutes(2)))
                    <h2 class="text-3xl md:text-4xl font-bold mb-2 flex items-center gap-2">
                        Welcome to Seremala Hodari, {{ explode(' ', Auth::user()->name)[0] }}! 
                        <svg class="w-8 h-8 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path></svg>
                    </h2>
                    <p class="text-green-100 text-lg font-medium">We are excited to have you! Start by exploring our collection below.</p>
                @else
                    <h2 class="text-3xl md:text-4xl font-bold mb-2 flex items-center gap-2">
                        Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!
                        <svg class="w-8 h-8 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path></svg>
                    </h2>
                    <p class="text-green-100 text-lg font-medium">Manage your profile, addresses, and order history.</p>
                @endif
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 -mt-16 relative z-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col p-6 hover:shadow-md transition">
                    <div class="flex-1">
                        <svg class="w-7 h-7 text-[#4e633d] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM4 16h16M5 12v8m14-8v8"></path></svg>
                        <h4 class="text-lg font-bold text-gray-900 mb-1">Browse Collection</h4>
                        <p class="text-gray-500 text-sm mb-6">Explore our latest premium furniture.</p>
                    </div>
                    <a href="{{ route('home') }}" class="w-full text-center bg-[#4e633d] text-white font-semibold py-2.5 rounded-lg hover:bg-[#3d4d30] transition">
                        Go to Shop
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col p-6 hover:shadow-md transition">
                    <div class="flex-1">
                        <svg class="w-7 h-7 text-[#4a362c] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <h4 class="text-lg font-bold text-gray-900 mb-1">My Profile</h4>
                        <p class="text-gray-500 text-sm mb-6">Update your name, email & password.</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="w-full text-center bg-[#4a362c] text-white font-semibold py-2.5 rounded-lg hover:bg-[#3a2a22] transition">
                        Edit Profile
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col p-6 hover:shadow-md transition cursor-pointer" onclick="openAddressModal()">
                    <div class="flex-1">
                        <svg class="w-7 h-7 text-[#d97d43] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <h4 class="text-lg font-bold text-gray-900 mb-1">Shipping Address</h4>
                        <p class="text-gray-500 text-sm mb-6">Manage your default delivery details.</p>
                    </div>
                    <button type="button" class="w-full text-center bg-[#d97d43] text-white font-semibold py-2.5 rounded-lg hover:bg-[#c66b35] transition">
                        Update Address
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col p-6 hover:shadow-md transition">
                    <div class="flex-1">
                        <svg class="w-7 h-7 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <h4 class="text-lg font-bold text-gray-900 mb-1">Help & Support</h4>
                        <p class="text-gray-500 text-sm mb-6">Need help with an order or product?</p>
                    </div>
                    <a href="{{ route('messages.index') }}" class="w-full text-center bg-gray-200 text-gray-800 font-semibold py-2.5 rounded-lg hover:bg-gray-300 transition">
                        Contact Us
                    </a>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">My Orders</h3>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    
                    @if($orders->count() > 0)
                        <div class="flex space-x-6 border-b border-gray-100 px-6 pt-4 overflow-x-auto custom-scrollbar">
                            <button onclick="filterOrders('all', this)" class="tab-btn active-tab pb-4 text-sm font-bold text-[#4e633d] border-b-2 border-[#4e633d] whitespace-nowrap transition-colors">All</button>
                            <button onclick="filterOrders('pending', this)" class="tab-btn pb-4 text-sm font-semibold text-gray-500 border-b-2 border-transparent hover:text-gray-800 whitespace-nowrap transition-colors">To Pay</button>
                            <button onclick="filterOrders('to be shipped', this)" class="tab-btn pb-4 text-sm font-semibold text-gray-500 border-b-2 border-transparent hover:text-gray-800 whitespace-nowrap transition-colors">To Be Shipped</button>
                            <button onclick="filterOrders('shipped', this)" class="tab-btn pb-4 text-sm font-semibold text-gray-500 border-b-2 border-transparent hover:text-gray-800 whitespace-nowrap transition-colors">Shipped</button>
                            <button onclick="filterOrders('completed', this)" class="tab-btn pb-4 text-sm font-semibold text-gray-500 border-b-2 border-transparent hover:text-gray-800 whitespace-nowrap transition-colors">Completed</button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-700">
                                <thead class="bg-gray-50/50 text-gray-500 uppercase text-xs font-semibold">
                                    <tr>
                                        <th class="px-6 py-4 tracking-wider">Order Number</th>
                                        <th class="px-6 py-4 tracking-wider">Date</th>
                                        <th class="px-6 py-4 tracking-wider">Total Amount</th>
                                        <th class="px-6 py-4 tracking-wider">Status</th>
                                        <th class="px-6 py-4 tracking-wider text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100" id="orders-table-body">
                                    @foreach($orders as $order)
                                        <tr class="hover:bg-gray-50 transition order-row" data-status="{{ strtolower($order->status) }}">
                                            <td class="px-6 py-5 font-bold text-gray-900">{{ $order->order_number }}</td>
                                            <td class="px-6 py-5">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="px-6 py-5 font-bold text-gray-900">Ksh {{ number_format($order->total_amount) }}</td>
                                            <td class="px-6 py-5">
                                                @if(strtolower($order->status) === 'pending')
                                                    <span class="bg-yellow-50 text-yellow-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">To Pay</span>
                                                @elseif(strtolower($order->status) === 'to be shipped')
                                                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">To Be Shipped</span>
                                                @elseif(strtolower($order->status) === 'shipped')
                                                    <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Shipped</span>
                                                @elseif(strtolower($order->status) === 'completed')
                                                    <span class="bg-green-50 text-green-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Completed</span>
                                                @elseif(strtolower($order->status) === 'cancelled' || strtolower($order->status) === 'failed')
                                                    <span class="bg-red-50 text-red-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Cancelled</span>
                                                @else
                                                    <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">{{ $order->status }}</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-5 text-right">
                                                @if(strtolower($order->status) === 'pending')
                                                    <a href="{{ route('payment.select', ['order_id' => $order->id]) }}" 
                                                       class="inline-block bg-gray-900 hover:bg-black text-white font-semibold text-xs px-4 py-2 rounded-lg transition shadow-sm">
                                                        Pay Now
                                                    </a>
                                                @elseif(strtolower($order->status) === 'completed')
                                                    @php
                                                        $totalItems = $order->orderItems->count();
                                                        $reviewedItemsCount = $order->reviews->where('user_id', Auth::id())->count();
                                                        $isFullyReviewed = ($totalItems > 0 && $totalItems === $reviewedItemsCount);
                                                    @endphp
                                                    @if($isFullyReviewed)
                                                        <span class="text-green-600 font-semibold text-sm flex items-center justify-end gap-1">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                            Reviewed
                                                        </span>
                                                    @else
                                                        <button onclick="openReviewModal({{ $order->id }})" class="text-[#4e633d] hover:text-[#3d4d30] font-semibold text-sm transition flex items-center justify-end gap-1 ml-auto">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                            Review Items
                                                        </button>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-16">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            <p class="text-gray-500 font-medium text-lg">You haven't placed any orders yet.</p>
                            <a href="{{ route('home') }}" class="text-[#4e633d] hover:text-[#3d4d30] font-bold mt-2 inline-block transition">
                                Start Shopping &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div id="address-modal" class="fixed inset-0 z-[100] bg-black/40 backdrop-blur-sm hidden flex items-center justify-center px-4 transition-opacity duration-300">
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden transform scale-95 transition-transform duration-300" id="address-modal-content">
                    
                    <div class="p-5 flex justify-between items-center border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#4e633d]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                            <h3 class="font-bold text-gray-900 text-lg">Edit Default Address</h3>
                        </div>
                        <button type="button" onclick="closeAddressModal()" class="text-gray-400 hover:text-gray-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form action="{{ route('profile.address.update') }}" method="POST" id="update-address-form" class="p-6">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-5">
                            <p class="text-xs font-medium text-gray-500 mb-2">Delivery Method</p>
                            <div class="flex bg-gray-100 p-1 rounded-lg border border-gray-200">
                                <label class="flex-1 text-center cursor-pointer">
                                    <input type="radio" name="delivery_type" value="door" class="peer sr-only" checked onchange="toggleModalDeliveryMode()">
                                    <div class="py-1.5 text-sm font-medium text-gray-500 rounded-md peer-checked:bg-[#4e633d] peer-checked:text-white transition-all shadow-none peer-checked:shadow-sm">
                                        Door Delivery 🏠
                                    </div>
                                </label>
                                <label class="flex-1 text-center cursor-pointer">
                                    <input type="radio" name="delivery_type" value="pickup" class="peer sr-only" onchange="toggleModalDeliveryMode()">
                                    <div class="py-1.5 text-sm font-medium text-gray-500 rounded-md peer-checked:bg-[#4e633d] peer-checked:text-white transition-all shadow-none peer-checked:shadow-sm">
                                        Pickup Station 📦
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div id="modal-section-door" class="space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                <input type="text" name="door_phone" value="{{ Auth::user()->phone }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm" placeholder="0712 345 678" required>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">County <span class="text-red-500">*</span></label>
                                <select name="door_county" id="modal_door_county" onchange="loadModalConstituencies('door')" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm" required>
                                    <option value="">Select...</option>
                                </select>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Constituency <span class="text-red-500">*</span></label>
                                    <select name="door_constituency" id="modal_door_constituency" onchange="loadModalWards('door')" disabled class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm disabled:bg-gray-100" required>
                                        <option value="">Select...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Ward <span class="text-red-500">*</span></label>
                                    <select name="door_ward" id="modal_door_ward" disabled class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm disabled:bg-gray-100" required>
                                        <option value="">Select...</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Street/Estate Name <span class="text-red-500">*</span></label>
                                <input type="text" name="door_street" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm" placeholder="e.g. Mamlaka Road" required>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">House/Apt Details <span class="text-red-500">*</span></label>
                                <input type="text" name="door_house" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm" placeholder="Apt 4B, 3rd Floor" required>
                            </div>
                        </div>

                        <div id="modal-section-pickup" class="space-y-4 hidden">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                <input type="text" name="pickup_phone" value="{{ Auth::user()->phone }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm" placeholder="0712 345 678">
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">County <span class="text-red-500">*</span></label>
                                <select name="pick_county" id="modal_pick_county" onchange="loadModalConstituencies('pick')" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm">
                                    <option value="">Select...</option>
                                </select>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Constituency <span class="text-red-500">*</span></label>
                                    <select name="pick_constituency" id="modal_pick_constituency" onchange="loadModalWards('pick')" disabled class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm disabled:bg-gray-100">
                                        <option value="">Select...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Ward <span class="text-red-500">*</span></label>
                                    <select name="pick_ward" id="modal_pick_ward" onchange="loadModalPickStations()" disabled class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm disabled:bg-gray-100">
                                        <option value="">Select...</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div id="modal-stations-list" class="space-y-2 hidden mt-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Available Stations <span class="text-red-500">*</span></label>
                            </div>
                        </div>

                        <div class="mt-4 mb-6">
                            <label class="inline-flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-[#4e633d] shadow-sm focus:ring-[#4e633d]" checked>
                                <span class="ml-2 text-sm text-gray-700 font-medium">Save as default shipping address</span>
                            </label>
                        </div>

                        <div class="flex gap-3">
                            <button type="button" onclick="closeAddressModal()" class="flex-1 bg-gray-400 text-white font-semibold py-2.5 rounded-md hover:bg-gray-500 transition shadow-sm">Cancel</button>
                            <button type="submit" class="flex-1 bg-[#4e633d] text-white font-semibold py-2.5 rounded-md hover:bg-[#3d4d30] transition shadow-sm">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            @foreach($orders as $order)
                @if(strtolower($order->status) === 'completed')
                    @php
                        $reviewedProductIds = $order->reviews->where('user_id', Auth::id())->pluck('product_id')->toArray();
                        $unreviewedItems = $order->orderItems->filter(function($item) use ($reviewedProductIds) {
                            return !in_array($item->product_id, $reviewedProductIds);
                        });
                    @endphp

                    @if($unreviewedItems->count() > 0)
                        <div id="review-modal-{{ $order->id }}" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden flex items-center justify-center px-4 transition-opacity">
                            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
                                <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                                    <h3 class="font-bold text-gray-900 text-lg">Leave a Review</h3>
                                    <button onclick="closeReviewModal({{ $order->id }})" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
                                </div>
                                <form action="{{ route('reviews.store') }}" method="POST" class="p-6">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Product to Review</label>
                                        <select name="product_id" required class="w-full rounded-md border-gray-300 focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm">
                                            <option value="" disabled selected>Choose an item...</option>
                                            @foreach($unreviewedItems as $item)
                                                <option value="{{ $item->product_id }}">{{ $item->product->name ?? 'Unknown Product' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Rating</label>
                                        <input type="hidden" name="rating" id="rating-input-{{ $order->id }}" value="0" required>
                                        <div class="flex gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg id="star-{{ $order->id }}-{{ $i }}" onclick="setRating({{ $order->id }}, {{ $i }})" onmouseover="hoverStar({{ $order->id }}, {{ $i }})" onmouseout="resetStar({{ $order->id }})" class="w-8 h-8 cursor-pointer text-gray-200 transition-colors transform hover:scale-110" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Feedback</label>
                                        <textarea name="comment" rows="3" class="w-full rounded-md border-gray-300 focus:border-[#4e633d] focus:ring focus:ring-[#4e633d]/20 text-sm resize-none"></textarea>
                                    </div>
                                    <button type="submit" class="w-full bg-[#4e633d] text-white font-semibold py-2.5 rounded-md hover:bg-[#3d4d30] transition shadow-sm">Submit Review</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endif
            @endforeach

            <script>
                function dismissAlert(id) {
                    const el = document.getElementById(id);
                    if (el) {
                        el.style.opacity = '0';
                        el.style.transform = 'translate(-50%, -20px)'; 
                        setTimeout(() => el.remove(), 500);
                    }
                }

                function filterOrders(status, buttonElement) {
                    let tabs = document.querySelectorAll('.tab-btn');
                    tabs.forEach(tab => {
                        tab.className = "tab-btn pb-4 text-sm font-semibold text-gray-500 border-b-2 border-transparent hover:text-gray-800 whitespace-nowrap transition-colors";
                    });
                    buttonElement.className = "tab-btn active-tab pb-4 text-sm font-bold text-[#4e633d] border-b-2 border-[#4e633d] whitespace-nowrap transition-colors";

                    let rows = document.querySelectorAll('.order-row');
                    rows.forEach(row => {
                        if (status === 'all') {
                            row.style.display = '';
                        } else {
                            let rowStatus = row.getAttribute('data-status');
                            if (status === 'cancelled' && rowStatus === 'failed') {
                                row.style.display = '';
                            } else if (rowStatus === status) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none'; 
                            }
                        }
                    });
                }

                const locationDB = {
                    "Nairobi": {
                        "Westlands": ["Parklands/Highridge", "Karura", "Kangemi", "Kitisuru", "Mountain View"],
                        "Dagoretti North": ["Kilimani", "Kawangware", "Kileleshwa", "Gatina", "Muthangari"],
                        "Dagoretti South": ["Mutu-ini", "Ngando", "Riruta", "Uthiru/Ruthimitu", "Waithaka"],
                        "Langata": ["Karen", "Nairobi West", "Mugumo-ini", "South C", "Nyayo Highrise"],
                        "Kibra": ["Laini Saba", "Lindi", "Makina", "Woodley/Kenyatta Golf Course", "Sarangombe"],
                        "Roysambu": ["Githurai", "Kahawa West", "Zimmerman", "Roysambu", "Kahawa"],
                        "Kasarani": ["Clay City", "Mwiki", "Kasarani", "Njiru", "Ruai"],
                        "Embakasi South": ["Imara Daima", "Kwa Njenga", "Kwa Reuben", "Pipeline", "Kware"],
                        "Embakasi North": ["Kariobangi North", "Dandora Area I", "Dandora Area II", "Dandora Area III", "Dandora Area IV"],
                        "Embakasi Central": ["Kayole North", "Kayole NorthCentral", "Kayole South", "Komarock", "Matopeni/Spring Valley"],
                        "Embakasi East": ["Upper Savanna", "Lower Savanna", "Embaksi", "Utawala", "Mihango"],
                        "Embakasi West": ["Umoja I", "Umoja II", "Mowlem", "Kariobangi South"],
                        "Makadara": ["Makongeni", "Maringo/Hamza", "Harambee", "Viwandani"],
                        "Kamukunji": ["Pumwani", "Eastleigh North", "Eastleigh South", "Airbase", "California"],
                        "Starehe": ["Nairobi Central", "Ngara", "Pangani", "Ziwani/Kariokor", "Landimawe"],
                        "Mathare": ["Hospital", "Mabatini", "Huruma", "Ngei", "Mlango Kubwa", "Kiamaiko"]
                    },
                    "Kiambu": {
                        "Kiambu Town": ["Ting'ang'a", "Ndumberi", "Riabai", "Township"],
                        "Ruiru": ["Gitothua", "Biashara", "Gatongora", "Kahawa Sukari", "Kahawa Wendani", "Kiuu", "Mwiki", "Mwihoko"],
                        "Kikuyu": ["Kikuyu", "Kinoo", "Sigona", "Karai", "Nachu"],
                        "Kabete": ["Gitaru", "Muguga", "Nyathuna", "Kabete", "Uthiru"],
                        "Thika Town": ["Township", "Kamenu", "Hospital", "Gatuanyaga", "Ngoliba"],
                        "Juja": ["Murera", "Theta", "Juja", "Witeithie", "Kalimoni"]
                    },
                    "Nakuru": {
                        "Nakuru Town East": ["Biashara", "Kivumbini", "Flamingo", "Menengai", "Nakuru East"],
                        "Nakuru Town West": ["Barut", "London", "Kaptembwa", "Kapkures", "Rhoda", "Shaabab"],
                        "Naivasha": ["Biashara", "Hell's Gate", "Lake View", "Mai Mahiu", "Maeilla", "Olkaria"]
                    },
                    "Mombasa": {
                        "Mvita": ["Mji wa Kale/Makadara", "Tudor", "Tononoka", "Shimanzi/Ganje", "Majengo"],
                        "Jomvu": ["Jomvu Kuu", "Miritini", "Mikindani"],
                        "Kisauni": ["Mjambere", "Junda", "Bamburi", "Mwakirunge", "Mtopanga", "Magogoni", "Shanzu"],
                        "Nyali": ["Frere Town", "Ziwa La Ng'ombe", "Mkomani", "Kongowea", "Kadzandani"],
                        "Likoni": ["Mtongwe", "Shika Adabu", "Bofu", "Likoni", "Timbwani"],
                        "Changamwe": ["Port Reitz", "Kipevu", "Airport", "Changamwe", "Chaani"]
                    },
                    "Kisumu": {
                        "Kisumu Central": ["Railways", "Migosi", "Shaurimoyo Kaloleni", "Market Milimani", "Kondele", "Nyalenda B"],
                        "Kisumu East": ["Kajulu", "Kolwa East", "Manyatta B", "Nyalenda A", "Kolwa Central"],
                        "Kisumu West": ["South West Kisumu", "Central Kisumu", "Kisumu North", "West Kisumu", "North West Kisumu"]
                    }
                };

                const globalDummyStations = [
                    { name: "Arcade towers 4th floor Room No. 23", fee: 100, hours: "Mon-Fri, 9am-5pm" },
                    { name: "Jim's Building ground floor Store No. 14", fee: 150, hours: "Mon-Sat, 8am-6pm" },
                    { name: "Epren Centre opposite Oilibya Petrol Station", fee: 200, hours: "Open 24/7" }
                ];

                function openAddressModal() {
                    const modal = document.getElementById('address-modal');
                    const content = document.getElementById('address-modal-content');
                    modal.classList.remove('hidden');
                    setTimeout(() => {
                        content.classList.remove('scale-95');
                        content.classList.add('scale-100');
                    }, 10);
                    
                    if(document.getElementById('modal_door_county').options.length <= 1) {
                        initModalCounties();
                    }
                }

                function closeAddressModal() {
                    const modal = document.getElementById('address-modal');
                    const content = document.getElementById('address-modal-content');
                    content.classList.remove('scale-100');
                    content.classList.add('scale-95');
                    setTimeout(() => {
                        modal.classList.add('hidden');
                    }, 300); 
                }

                function toggleModalDeliveryMode() {
                    const type = document.querySelector('input[name="delivery_type"]:checked').value;
                    const doorSec = document.getElementById('modal-section-door');
                    const pickSec = document.getElementById('modal-section-pickup');

                    if (type === 'door') {
                        doorSec.style.display = 'block';
                        pickSec.style.display = 'none';
                        document.querySelector('#modal-section-door input[name="door_phone"]').required = true;
                        document.querySelector('#modal_door_county').required = true;
                        document.querySelector('#modal_door_constituency').required = true;
                        document.querySelector('#modal_door_ward').required = true;
                        document.querySelector('#modal-section-door input[name="door_street"]').required = true;
                        document.querySelector('#modal-section-door input[name="door_house"]').required = true;
                        
                        document.querySelector('#modal-section-pickup input[name="pickup_phone"]').required = false;
                        document.querySelector('#modal_pick_county').required = false;
                    } else {
                        doorSec.style.display = 'none';
                        pickSec.style.display = 'block';
                        document.querySelector('#modal-section-pickup input[name="pickup_phone"]').required = true;
                        document.querySelector('#modal_pick_county').required = true;
                        
                        document.querySelector('#modal-section-door input[name="door_phone"]').required = false;
                        document.querySelector('#modal_door_county').required = false;
                        document.querySelector('#modal_door_constituency').required = false;
                        document.querySelector('#modal_door_ward').required = false;
                        document.querySelector('#modal-section-door input[name="door_street"]').required = false;
                        document.querySelector('#modal-section-door input[name="door_house"]').required = false;
                    }
                }

                function initModalCounties() {
                    const doorCounty = document.getElementById('modal_door_county');
                    const pickCounty = document.getElementById('modal_pick_county');
                    const counties = Object.keys(locationDB).sort();

                    counties.forEach(county => {
                        doorCounty.add(new Option(county, county));
                        pickCounty.add(new Option(county, county));
                    });
                }

                function loadModalConstituencies(prefix) {
                    const county = document.getElementById(`modal_${prefix}_county`).value;
                    const constSelect = document.getElementById(`modal_${prefix}_constituency`);
                    const wardSelect = document.getElementById(`modal_${prefix}_ward`);
                    
                    constSelect.innerHTML = '<option value="">Select...</option>';
                    wardSelect.innerHTML = '<option value="">Select...</option>';
                    constSelect.disabled = true;
                    wardSelect.disabled = true;

                    if (county && locationDB[county]) {
                        constSelect.disabled = false;
                        Object.keys(locationDB[county]).sort().forEach(constituency => {
                            constSelect.add(new Option(constituency, constituency));
                        });
                    }
                }

                function loadModalWards(prefix) {
                    const county = document.getElementById(`modal_${prefix}_county`).value;
                    const constituency = document.getElementById(`modal_${prefix}_constituency`).value;
                    const wardSelect = document.getElementById(`modal_${prefix}_ward`);
                    
                    wardSelect.innerHTML = '<option value="">Select...</option>';
                    wardSelect.disabled = true;

                    if (constituency && locationDB[county][constituency]) {
                        wardSelect.disabled = false;
                        locationDB[county][constituency].sort().forEach(ward => {
                            wardSelect.add(new Option(ward, ward));
                        });
                    }
                }

                function loadModalPickStations() {
                    const ward = document.getElementById('modal_pick_ward').value;
                    const list = document.getElementById('modal-stations-list');

                    list.innerHTML = '<label class="block text-xs font-medium text-gray-700 mb-1">Available Stations <span class="text-red-500">*</span></label>';
                    list.style.display = 'none';

                    if (ward) {
                        globalDummyStations.forEach(station => {
                            list.innerHTML += `
                            <label class="flex items-center p-3 border border-gray-200 rounded-md cursor-pointer hover:bg-gray-50 transition mb-2">
                                <input type="radio" name="station_id" value="${station.name}" class="text-[#4e633d] focus:ring-[#4e633d]" required>
                                <div class="ml-3">
                                    <p class="font-medium text-gray-800 text-sm">${station.name}</p>
                                </div>
                            </label>`;
                        });
                        list.style.display = 'block';
                    }
                }

                function openReviewModal(orderId) { document.getElementById('review-modal-' + orderId).classList.remove('hidden'); }
                function closeReviewModal(orderId) { document.getElementById('review-modal-' + orderId).classList.add('hidden'); }
                function hoverStar(orderId, rating) {
                    for(let i=1; i<=5; i++) {
                        document.getElementById(`star-${orderId}-${i}`).style.color = i <= rating ? '#facc15' : '#e5e7eb'; 
                    }
                }
                function resetStar(orderId) {
                    let currentRating = document.getElementById(`rating-input-${orderId}`).value;
                    for(let i=1; i<=5; i++) {
                        document.getElementById(`star-${orderId}-${i}`).style.color = i <= currentRating ? '#facc15' : '#e5e7eb';
                    }
                }
                function setRating(orderId, rating) {
                    document.getElementById(`rating-input-${orderId}`).value = rating;
                    resetStar(orderId);
                }
            </script>

            <style>
                .custom-scrollbar::-webkit-scrollbar { height: 4px; }
                .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
                .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
                .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
            </style>

        </div>
    </div>
</x-app-layout>