<x-app-layout>
    <div class="py-12 bg-[#faf9f6] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <h1 class="text-3xl font-black text-[#4a362c]">Checkout</h1>
                <p class="text-gray-500 mt-1">Please confirm your delivery details below.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl">
                    <ul class="list-disc list-inside text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST" id="checkout-form" class="flex flex-col lg:flex-row gap-8">
                @csrf
                <input type="hidden" name="calculated_shipping" id="hidden-shipping-fee" value="0">
                <input type="hidden" name="use_default_address" id="use_default_address" value="0">
                
                <div class="flex-1">
                    
                    @if(Auth::user()->address)
                        <div id="default-address-card" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-[#566d46] relative overflow-hidden mb-8 transition-all">
                            <div class="absolute top-0 left-0 w-2 h-full bg-[#566d46]"></div>
                            <div class="flex justify-between items-start pl-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="bg-[#566d46] text-white text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-md shadow-sm">Default Address</span>
                                        @if(str_starts_with(Auth::user()->address, 'Pickup'))
                                            <span class="bg-[#d97d43]/10 text-[#d97d43] border border-[#d97d43]/20 text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-md">Pickup Station</span>
                                        @else
                                            <span class="bg-[#566d46]/10 text-[#566d46] border border-[#566d46]/20 text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-md">Door Delivery</span>
                                        @endif
                                    </div>
                                    <p class="font-black text-gray-900 text-xl mb-1">{{ Auth::user()->name }}</p>
                                    <p class="text-gray-700 font-semibold mb-1">{{ Auth::user()->address }}</p>
                                    <p class="text-gray-500 text-sm font-medium">{{ Auth::user()->city }} | {{ Auth::user()->phone }}</p>
                                </div>
                                <button type="button" onclick="showManualAddressForm()" class="text-[#d97d43] hover:bg-[#d97d43] hover:text-white font-bold text-sm bg-[#d97d43]/10 px-4 py-2.5 rounded-xl transition">
                                    Change
                                </button>
                            </div>
                        </div>
                    @endif

                    <div id="manual-address-section" class="{{ Auth::user()->address ? 'hidden' : '' }} space-y-8 mb-8">
                        
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">1. Delivery Method</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="relative border-2 border-[#566d46] bg-[#566d46]/5 rounded-xl p-4 cursor-pointer flex items-start gap-4 transition-all" id="label-door">
                                    <input type="radio" name="delivery_type" value="door" class="mt-1 text-[#566d46] focus:ring-[#566d46]" checked onchange="toggleDeliveryMode()">
                                    <div>
                                        <div class="flex items-center gap-2 font-bold text-[#4a362c]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                            Door Delivery
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Delivered directly to your home or office.</p>
                                    </div>
                                </label>

                                <label class="relative border-2 border-gray-200 rounded-xl p-4 cursor-pointer flex items-start gap-4 hover:border-gray-300 transition-all" id="label-pickup">
                                    <input type="radio" name="delivery_type" value="pickup" class="mt-1 text-[#566d46] focus:ring-[#566d46]" onchange="toggleDeliveryMode()">
                                    <div>
                                        <div class="flex items-center gap-2 font-bold text-gray-700">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                            Pickup Station
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Collect from a station near you.</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div id="section-door" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-6 block">
                            <h2 class="text-lg font-bold text-gray-900 mb-2">2. Shipping Address</h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                                    <input type="text" id="door_name" value="{{ Auth::user()->name }}" readonly class="w-full rounded-xl border-gray-300 bg-gray-50 text-gray-500 cursor-not-allowed">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number *</label>
                                    <input type="text" name="door_phone" value="{{ old('door_phone', Auth::user()->phone) }}" placeholder="07XX XXX XXX" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">County *</label>
                                    <select name="door_county" id="door_county" onchange="loadConstituencies('door'); updateDoorPreview();" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                                        <option value="">Select County...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Constituency *</label>
                                    <select name="door_constituency" id="door_constituency" onchange="loadWards('door'); updateDoorPreview();" disabled class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20 disabled:bg-gray-100">
                                        <option value="">Select Constituency...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Ward *</label>
                                    <select name="door_ward" id="door_ward" onchange="updateDoorPreview();" disabled class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20 disabled:bg-gray-100">
                                        <option value="">Select Ward...</option>
                                    </select>
                                </div>
                                <div class="md:col-span-3 mt-2 border-t border-gray-100 pt-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-1">Street / Estate Name *</label>
                                            <input type="text" name="door_street" id="door_street" onkeyup="updateDoorPreview()" placeholder="e.g. Mamlaka Road, Sunshine Estate" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-1">House / Apt Details *</label>
                                            <input type="text" name="door_house" id="door_house" onkeyup="updateDoorPreview()" placeholder="e.g. Apt 4B, 3rd Floor" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-bold text-gray-700 mb-1">Landmark (Optional)</label>
                                            <input type="text" name="door_landmark" id="door_landmark" placeholder="e.g. Opposite Shell Petrol Station" class="w-full rounded-xl border-gray-300 focus:border-[#566d46] focus:ring focus:ring-[#566d46]/20">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="save_default" value="1" class="rounded text-[#566d46] focus:ring-0 w-4 h-4" checked>
                                    <span class="text-sm font-medium text-gray-700">Save this as my default shipping address</span>
                                </label>
                            </div>
                        </div>

                        <div id="section-pickup" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hidden">
                            <h2 class="text-lg font-bold text-gray-900 mb-6">2. Select Pickup Station</h2>
                            <div class="mb-4">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Your Phone Number *</label>
                                <input type="text" name="pickup_phone" value="{{ old('pickup_phone', Auth::user()->phone) }}" placeholder="We'll text you when it's ready" class="w-full rounded-xl border-gray-300 focus:border-[#566d46]">
                            </div>
                            <div class="space-y-4 mb-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">County</label>
                                    <select id="pick_county" name="pick_county" onchange="loadConstituencies('pick')" class="w-full rounded-xl border-gray-300 text-sm font-bold text-gray-800">
                                        <option value="">Select County...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Constituency</label>
                                    <select id="pick_constituency" name="pick_constituency" onchange="loadWards('pick')" disabled class="w-full rounded-xl border-gray-300 text-sm font-bold text-gray-800 disabled:bg-gray-100">
                                        <option value="">Select Constituency...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Ward / Area</label>
                                    <select id="pick_ward" name="pick_ward" onchange="loadPickStations()" disabled class="w-full rounded-xl border-gray-300 text-sm font-bold text-gray-800 disabled:bg-gray-100">
                                        <option value="">Select Area...</option>
                                    </select>
                                </div>
                            </div>
                            <div id="stations-list" class="space-y-3 hidden">
                                <p class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-3">Available Stations</p>
                            </div>
                        </div>

                    </div>

                    <div id="delivery-speed-section" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hidden">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Delivery Speed</h2>
                        <div class="space-y-3">
                            
                            <label id="card-standard" class="flex items-center justify-between p-4 border-2 border-[#566d46] bg-[#566d46]/5 rounded-xl cursor-pointer transition-all shadow-sm">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="shipping_tier" id="radio-standard" value="standard" class="w-5 h-5 text-[#566d46] border-gray-300 focus:ring-[#566d46]" checked onchange="updateShippingTier()">
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm">Standard Delivery</p>
                                        <p class="text-xs text-gray-500 mt-0.5" id="date-standard">Delivered by ...</p>
                                    </div>
                                </div>
                                <span class="font-black text-[#566d46]" id="label-fee-standard">Calculating...</span>
                            </label>

                            <label id="card-express" class="flex items-center justify-between p-4 border-2 border-gray-200 bg-white hover:border-gray-300 rounded-xl cursor-pointer transition-all shadow-sm">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="shipping_tier" id="radio-express" value="express" class="w-5 h-5 text-[#566d46] border-gray-300 focus:ring-[#566d46]" onchange="updateShippingTier()">
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm">Express Delivery</p>
                                        <p class="text-xs text-gray-500 mt-0.5" id="date-express">Delivered by ...</p>
                                    </div>
                                </div>
                                <span class="font-black text-gray-700" id="label-fee-express">Calculating...</span>
                            </label>

                        </div>
                    </div>

                </div> <div class="w-full lg:w-96 shrink-0">
                    <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100 sticky top-28">
                        <h2 class="text-lg font-black text-[#4a362c] border-b border-gray-100 pb-4 mb-4">Order Summary</h2>
                        
                        <div class="space-y-3 text-sm text-gray-600 mb-6">
                            <div class="flex justify-between">
                                <span>Subtotal ({{ count($cart ?? []) }} items)</span>
                                <span class="font-bold text-gray-900" id="summary-subtotal" data-value="{{ $subtotal }}">Ksh {{ number_format($subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-blue-600">
                                <span>Shipping Fee</span>
                                <span class="font-bold" id="summary-shipping">Select Location</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-900">Total</span>
                                <span class="text-2xl font-black text-[#566d46]" id="summary-total">Ksh {{ number_format($subtotal) }}</span>
                            </div>
                            <p class="text-xs text-gray-400 text-right mt-1">Inclusive of VAT</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6">
                            <span class="font-bold text-gray-800 text-xs uppercase tracking-wider mb-2 block">Delivery To:</span>
                            <p id="preview-destination" class="text-sm text-gray-600 font-medium leading-relaxed">
                                Please fill out your address.
                            </p>
                        </div>

                        <button type="submit" class="w-full bg-[#d97d43] text-white font-black text-lg py-4 rounded-xl hover:bg-[#c66b35] transition shadow-lg flex justify-center items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Proceed to Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Date Logic
        const today = new Date();
        let std = new Date(today); std.setDate(std.getDate() + 3);
        let exp = new Date(today); exp.setDate(exp.getDate() + 1);

        const dateOptions = { weekday: 'long', month: 'short', day: 'numeric' };
        document.getElementById('date-standard').innerText = 'Delivered by ' + std.toLocaleDateString('en-US', dateOptions);
        document.getElementById('date-express').innerText = 'Delivered by ' + exp.toLocaleDateString('en-US', dateOptions);

        // System Data
        const deliveryFees = @json($deliveryZones ?? []);
        let currentDoorBaseFee = 0;
        let currentPickupFee = 0;

        // User Saved Data Logic
        let usingDefaultAddress = {{ Auth::user()->address ? 'true' : 'false' }};
        const savedAddress = @json(Auth::user()->address ?? '');
        const savedCity = @json(Auth::user()->city ?? '');
        const isSavedPickup = savedAddress.startsWith('Pickup');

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

        window.onload = function() {
            initCounties();
            initCheckout();
        };

        function initCheckout() {
            if (usingDefaultAddress) {
                document.getElementById('use_default_address').value = '1';
                document.getElementById('manual-address-section').classList.add('hidden');
                
                document.querySelectorAll('#manual-address-section input, #manual-address-section select').forEach(el => el.required = false);

                if (isSavedPickup) {
                    document.getElementById('delivery-speed-section').style.display = 'none';
                    let fee = 150; 
                    globalDummyStations.forEach(s => {
                        if (savedAddress.includes(s.name)) fee = s.fee;
                    });
                    updateTotals(fee);
                    document.getElementById('preview-destination').innerText = savedAddress;
                } else {
                    document.getElementById('delivery-speed-section').style.display = 'block';
                    currentDoorBaseFee = deliveryFees[savedCity] || deliveryFees[savedCity.toLowerCase()] || 500;
                    updateShippingTier();
                    document.getElementById('preview-destination').innerText = savedAddress + ', ' + savedCity;
                }
            } else {
                document.getElementById('use_default_address').value = '0';
                document.getElementById('manual-address-section').classList.remove('hidden');
                const defaultCard = document.getElementById('default-address-card');
                if(defaultCard) defaultCard.classList.add('hidden');
                
                toggleDeliveryMode(); 
            }
        }

        function showManualAddressForm() {
            usingDefaultAddress = false;
            initCheckout();
        }

        function initCounties() {
            const doorCounty = document.getElementById('door_county');
            const pickCounty = document.getElementById('pick_county');
            const counties = Object.keys(locationDB).sort();

            counties.forEach(county => {
                doorCounty.add(new Option(county, county));
                pickCounty.add(new Option(county, county));
            });
        }

        function loadConstituencies(prefix) {
            const county = document.getElementById(`${prefix}_county`).value;
            const constSelect = document.getElementById(`${prefix}_constituency`);
            const wardSelect = document.getElementById(`${prefix}_ward`);
            
            constSelect.innerHTML = '<option value="">Select Constituency...</option>';
            wardSelect.innerHTML = '<option value="">Select Ward...</option>';
            constSelect.disabled = true;
            wardSelect.disabled = true;

            if (county && locationDB[county]) {
                constSelect.disabled = false;
                Object.keys(locationDB[county]).sort().forEach(constituency => {
                    constSelect.add(new Option(constituency, constituency));
                });
                
                if (prefix === 'door') {
                    currentDoorBaseFee = deliveryFees[county] || deliveryFees[county.toLowerCase()] || 500;
                    updateShippingTier();
                }
            } else if (prefix === 'door') {
                currentDoorBaseFee = 0;
                updateShippingTier();
            }
        }

        function loadWards(prefix) {
            const county = document.getElementById(`${prefix}_county`).value;
            const constituency = document.getElementById(`${prefix}_constituency`).value;
            const wardSelect = document.getElementById(`${prefix}_ward`);
            
            wardSelect.innerHTML = '<option value="">Select Ward...</option>';
            wardSelect.disabled = true;

            if (constituency && locationDB[county][constituency]) {
                wardSelect.disabled = false;
                locationDB[county][constituency].sort().forEach(ward => {
                    wardSelect.add(new Option(ward, ward));
                });
            }
        }

        // --- NEW: JS LOGIC FOR NATIVE RADIO BUTTON CARDS ---
        function updateShippingTier() {
            const standardLabel = document.getElementById('label-fee-standard');
            const expressLabel = document.getElementById('label-fee-express');
            
            // Handle active/inactive UI states
            const isExpress = document.getElementById('radio-express').checked;
            const cardStd = document.getElementById('card-standard');
            const cardExp = document.getElementById('card-express');

            if (isExpress) {
                cardExp.className = "flex items-center justify-between p-4 border-2 border-[#566d46] bg-[#566d46]/5 rounded-xl cursor-pointer transition-all shadow-sm";
                cardStd.className = "flex items-center justify-between p-4 border-2 border-gray-200 bg-white hover:border-gray-300 rounded-xl cursor-pointer transition-all shadow-sm";
                expressLabel.classList.replace('text-gray-700', 'text-[#566d46]');
                standardLabel.classList.replace('text-[#566d46]', 'text-gray-700');
            } else {
                cardStd.className = "flex items-center justify-between p-4 border-2 border-[#566d46] bg-[#566d46]/5 rounded-xl cursor-pointer transition-all shadow-sm";
                cardExp.className = "flex items-center justify-between p-4 border-2 border-gray-200 bg-white hover:border-gray-300 rounded-xl cursor-pointer transition-all shadow-sm";
                standardLabel.classList.replace('text-gray-700', 'text-[#566d46]');
                expressLabel.classList.replace('text-[#566d46]', 'text-gray-700');
            }

            const hasBaseFee = currentDoorBaseFee > 0;

            if (hasBaseFee) {
                const expressFee = currentDoorBaseFee + 700;
                standardLabel.innerText = 'Ksh ' + currentDoorBaseFee.toLocaleString();
                expressLabel.innerText = 'Ksh ' + expressFee.toLocaleString();

                const finalFee = isExpress ? expressFee : currentDoorBaseFee;
                updateTotals(finalFee);
            } else {
                standardLabel.innerText = 'Select County First';
                expressLabel.innerText = 'Select County First';
                updateTotals(0);
            }
        }

        function updateDoorPreview() {
            if (usingDefaultAddress) return;

            const type = document.querySelector('input[name="delivery_type"]:checked').value;
            if (type !== 'door') return;

            const name = document.getElementById('door_name').value;
            const county = document.getElementById('door_county').value;
            const constituency = document.getElementById('door_constituency').value;
            const ward = document.getElementById('door_ward').value;
            const street = document.getElementById('door_street').value;
            const house = document.getElementById('door_house').value;

            let parts = [];
            if (name) parts.push(name);
            if (house) parts.push(house);
            if (street) parts.push(street);
            if (ward) parts.push(ward);
            if (constituency) parts.push(constituency);
            if (county) parts.push(county);

            const previewText = parts.length > 1 ? parts.join(', ') + '.' : 'Please fill out your address.';
            document.getElementById('preview-destination').innerText = previewText;
        }

        function loadPickStations() {
            const ward = document.getElementById('pick_ward').value;
            const list = document.getElementById('stations-list');

            list.innerHTML = '<p class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-3">Available Stations</p>';
            list.style.display = 'none';

            if (ward) {
                globalDummyStations.forEach(station => {
                    list.innerHTML += `
                    <label class="flex items-center justify-between p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-[#566d46]/5 transition mb-2">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="station_id" value="${station.name}" class="text-[#566d46]" onchange="selectStation('${station.name}', ${station.fee})" required>
                            <div>
                                <p class="font-bold text-gray-800 text-sm">${station.name}</p>
                                <p class="text-xs text-blue-600 mt-0.5">🕒 ${station.hours}</p>
                            </div>
                        </div>
                        <span class="font-black text-[#566d46]">Ksh ${station.fee}</span>
                    </label>`;
                });
                list.style.display = 'block';
            }
        }

        function selectStation(name, fee) {
            currentPickupFee = fee;
            updateTotals(fee);
            document.getElementById('preview-destination').innerText = 'Pickup Station: ' + name;
        }

        function toggleDeliveryMode() {
            if(usingDefaultAddress) return;

            const type = document.querySelector('input[name="delivery_type"]:checked').value;
            const doorSec = document.getElementById('section-door');
            const pickSec = document.getElementById('section-pickup');
            const lblDoor = document.getElementById('label-door');
            const lblPick = document.getElementById('label-pickup');
            const speedSec = document.getElementById('delivery-speed-section');

            if (type === 'door') {
                doorSec.style.display = 'block';
                pickSec.style.display = 'none';
                speedSec.style.display = 'block'; 

                lblDoor.classList.add('border-[#566d46]', 'bg-[#566d46]/5');
                lblDoor.classList.remove('border-gray-200');
                lblPick.classList.remove('border-[#566d46]', 'bg-[#566d46]/5');
                lblPick.classList.add('border-gray-200');
                
                document.querySelector('input[name="door_phone"]').required = true;
                document.getElementById('door_county').required = true;
                document.getElementById('door_constituency').required = true;
                document.getElementById('door_ward').required = true;
                document.querySelector('input[name="door_street"]').required = true;
                document.querySelector('input[name="door_house"]').required = true;
                
                document.querySelector('input[name="pickup_phone"]').required = false;
                document.getElementById('pick_county').required = false;
                
                const county = document.getElementById('door_county').value;
                if (county) {
                    currentDoorBaseFee = deliveryFees[county] || deliveryFees[county.toLowerCase()] || 500;
                } else {
                    currentDoorBaseFee = 0;
                }
                updateShippingTier();
                updateDoorPreview();

            } else {
                doorSec.style.display = 'none';
                pickSec.style.display = 'block';
                speedSec.style.display = 'none'; 

                lblPick.classList.add('border-[#566d46]', 'bg-[#566d46]/5');
                lblPick.classList.remove('border-gray-200');
                lblDoor.classList.remove('border-[#566d46]', 'bg-[#566d46]/5');
                lblDoor.classList.add('border-gray-200');

                document.querySelector('input[name="pickup_phone"]').required = true;
                document.getElementById('pick_county').required = true;
                
                document.querySelector('input[name="door_phone"]').required = false;
                document.getElementById('door_county').required = false;
                document.getElementById('door_constituency').required = false;
                document.getElementById('door_ward').required = false;
                document.querySelector('input[name="door_street"]').required = false;
                document.querySelector('input[name="door_house"]').required = false;

                updateTotals(currentPickupFee);
                if (!document.querySelector('input[name="station_id"]:checked')) {
                    document.getElementById('preview-destination').innerText = 'Please select a pickup station';
                }
            }
        }

        function updateTotals(shippingFee) {
            const subtotal = parseInt(document.getElementById('summary-subtotal').getAttribute('data-value'));
            const total = subtotal + shippingFee;

            document.getElementById('hidden-shipping-fee').value = shippingFee;
            document.getElementById('summary-shipping').innerText = shippingFee === 0 ? 'Select Location' : 'Ksh ' + shippingFee.toLocaleString();
            document.getElementById('summary-total').innerText = 'Ksh ' + total.toLocaleString();
        }
    </script>
</x-app-layout>