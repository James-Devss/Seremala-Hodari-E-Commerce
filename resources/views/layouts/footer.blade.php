@if(!request()->routeIs('profile.edit') && !request()->is('admin*'))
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
                        <a href="tel:+254700716694" class="text-lg font-bold text-white hover:text-[#d97d43] transition-colors">+254 700 716 694</a>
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
                    <div class="bg-green-700 text-white text-[10px] font-black px-2 py-1 rounded shadow-sm tracking-wide">M-PESA</div>
                    <div class="bg-[#003087] text-white text-[10px] font-black px-2 py-1 rounded shadow-sm italic tracking-wide">PayPal</div>
                </div>

                <div class="flex items-center gap-6 text-sm text-gray-400">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>
@endif