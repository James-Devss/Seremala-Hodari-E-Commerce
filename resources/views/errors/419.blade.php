<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-[#faf9f6] px-4 relative overflow-hidden">
        
        <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(#4a362c 1px, transparent 1px); background-size: 32px 32px;"></div>

        <div class="relative z-10 text-center max-w-lg bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
            
            <div class="w-24 h-24 bg-[#fcecdb] rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg class="w-12 h-12 text-[#d97d43]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>

            <h1 class="text-4xl font-black text-[#4a362c] mb-2 tracking-tight">Session Expired</h1>
            <p class="text-sm font-bold text-gray-400 tracking-widest uppercase mb-6">Error 419</p>
            
            <p class="text-gray-600 mb-8 font-medium leading-relaxed">
                For your security, your session has timed out due to inactivity. Don't worry, no data was lost! Just refresh the page to generate a new secure token and try again.
            </p>
            
            <a href="{{ url()->previous() }}" class="inline-flex items-center justify-center bg-[#566d46] hover:bg-[#455838] text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 w-full sm:w-auto">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Refresh Page
            </a>
            
            <div class="mt-6">
                <a href="{{ route('home') }}" class="text-sm font-semibold text-[#566d46] hover:text-[#455838] transition-colors">
                    &larr; Back to Homepage
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>