<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Store Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div id="set-alert" class="mb-6 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-sm flex justify-between items-center transition-opacity duration-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="document.getElementById('set-alert').style.display='none'" class="text-emerald-700 hover:text-emerald-900 font-bold">&times;</button>
                </div>
                <script>setTimeout(() => { let b = document.getElementById('set-alert'); if(b){ b.style.opacity='0'; setTimeout(()=>b.style.display='none',500); } }, 4000);</script>
            @endif

            <div class="flex flex-col md:flex-row gap-8">
                
                @include('admin.settings.partials.navigation')

                <div class="flex-1 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <form action="{{ route('admin.settings.shipping.update') }}" method="POST">
                        @csrf
                        
                        <h3 class="text-xl font-bold text-[#4a362c] mb-8 border-b border-gray-100 pb-4 flex items-center gap-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16V15m0 1v-8"></path></svg>
                            Shipping & Delivery
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6 mb-8">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Free Delivery Threshold ({{ $settings['currency'] ?? 'Ksh' }})</label>
                                <input type="number" name="free_delivery_threshold" value="{{ old('free_delivery_threshold', $settings['free_delivery_threshold'] ?? '') }}" placeholder="e.g. 50000" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                                <p class="text-xs text-gray-500 mt-1">Leave blank or 0 for no free delivery threshold.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Allow Local Pickup</label>
                                <select name="pickup_enabled" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                                    @php $pickup = old('pickup_enabled', $settings['pickup_enabled'] ?? 'no'); @endphp
                                    <option value="yes" {{ $pickup === 'yes' ? 'selected' : '' }}>Yes, allow customers to pick up at store (Free)</option>
                                    <option value="no" {{ $pickup === 'no' ? 'selected' : '' }}>No, delivery only</option>
                                </select>
                            </div>
                            <div class="md:col-span-2 bg-[#fdfaf6] p-6 rounded-2xl border border-orange-100">
                                <label class="block text-lg font-bold text-[#4a362c] mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-[#d97d43]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Delivery Zones & Fees
                                </label>
                                <textarea name="delivery_zones" rows="6" placeholder="Nairobi: 500&#10;Kiambu: 700&#10;Nakuru: 1200" class="w-full rounded-xl border-gray-300 focus:border-[#d97d43] focus:ring focus:ring-[#d97d43]/20 font-mono text-sm leading-relaxed">{{ old('delivery_zones', $settings['delivery_zones'] ?? "Nairobi: 500\nKiambu: 700\nNakuru: 1200") }}</textarea>
                                <div class="mt-3 flex gap-2 items-start p-3 bg-white rounded-lg border border-gray-100 text-gray-600">
                                    <svg class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-xs"><strong>Format:</strong> Location Name: Fee (one per line). Example: <span class="bg-gray-100 px-2 py-0.5 rounded text-gray-700 inline-block font-mono">Nairobi: 500</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="px-10 bg-[#566d46] text-white font-bold py-3.5 rounded-xl hover:bg-[#455838] transition shadow-md flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Save Shipping Settings
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>