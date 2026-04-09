<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-[#faf9f6] px-4 relative overflow-hidden">
        
        <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(#4a362c 1px, transparent 1px); background-size: 32px 32px;"></div>

        <div class="relative z-10 text-center max-w-lg bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
            
            <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-red-100">
                <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                </svg>
            </div>

            <h1 class="text-4xl font-black text-[#4a362c] mb-2 tracking-tight">Access Denied</h1>
            <p class="text-sm font-bold text-gray-400 tracking-widest uppercase mb-6">Error 403 - Forbidden</p>
            
            <p class="text-gray-600 mb-8 font-medium leading-relaxed">
                Oops! It looks like you've wandered into a restricted area. This section requires administrator privileges to view. Let's get you back to familiar territory.
            </p>
            
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center bg-[#566d46] hover:bg-[#455838] text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 w-full sm:w-auto">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Return to Shop
            </a>
            
            <div class="mt-6">
                <a href="{{ url()->previous() }}" class="text-sm font-semibold text-gray-500 hover:text-[#4a362c] transition-colors">
                    &larr; Go Back
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>