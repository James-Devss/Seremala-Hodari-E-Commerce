<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-[#faf9f6] px-4 relative overflow-hidden">
        <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(#4a362c 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="relative z-10 text-center max-w-lg bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-gray-200">
                <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.83-5.83m0 0l2.12-2.12a1.5 1.5 0 00-2.12-2.12l-2.12 2.12m-4.24-4.24l-2.12 2.12a1.5 1.5 0 002.12 2.12l2.12-2.12m-4.24 4.24l-5.83 5.83a2.652 2.652 0 003.75 3.75l5.83-5.83m0 0l2.12-2.12a1.5 1.5 0 00-2.12-2.12l-2.12 2.12"></path></svg>
            </div>
            <h1 class="text-4xl font-black text-[#4a362c] mb-2 tracking-tight">System Maintenance</h1>
            <p class="text-sm font-bold text-gray-400 tracking-widest uppercase mb-6">Error 500 - Server Fault</p>
            <p class="text-gray-600 mb-8 font-medium leading-relaxed">
                Our servers encountered an unexpected hiccup while processing your request. Our technical team has been automatically notified and is looking into it. 
            </p>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center bg-[#566d46] hover:bg-[#455838] text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 w-full sm:w-auto">
                Return to Homepage
            </a>
        </div>
    </div>
</x-guest-layout>