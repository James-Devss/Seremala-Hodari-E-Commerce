<x-guest-layout>
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-contain bg-no-repeat bg-center bg-gray-900" style="background-image: url('{{ asset('images/background.png') }}');">
        
        <div class="absolute inset-0 bg-black/20 backdrop-blur-[2px]"></div>

        <a href="/" class="absolute top-6 left-6 md:top-8 md:left-8 z-20 flex items-center space-x-3 group">
            <div class="bg-white/80 backdrop-blur-md p-2 rounded-xl shadow-lg border border-white/40 transition-all duration-300 group-hover:bg-white group-hover:scale-105">
                <img src="{{ asset('images/logo.png') }}" alt="Seremala Hodari Logo" class="w-12 h-12 object-cover rounded-lg">
            </div>
            <h1 class="text-white text-xl md:text-2xl font-bold tracking-wide drop-shadow-md transition-colors group-hover:text-gray-100">Seremala Hodari</h1>
        </a>

        <div class="relative z-10 w-full max-w-[460px] bg-[#faf9f6]/95 backdrop-blur-xl rounded-3xl p-8 md:p-10 shadow-2xl border border-white/60 mx-4 text-center">
            
            <div class="mx-auto w-20 h-20 bg-[#fcecdb] rounded-full flex items-center justify-center mb-6 shadow-inner ring-4 ring-white">
                <svg class="w-10 h-10 text-[#d97d43]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                </svg>
            </div>

            <h2 class="text-[28px] font-bold text-[#4a362c] mb-3 tracking-tight">Check your inbox</h2>
            <p class="text-gray-600 text-[15px] leading-relaxed mb-8">
                Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-6 font-semibold text-sm text-[#566d46] bg-[#566d46]/10 p-4 rounded-xl border border-[#566d46]/20 flex items-start gap-3 text-left">
                    <svg class="w-5 h-5 text-[#566d46] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    A new verification link has been sent to the email address you provided during registration.
                </div>
            @endif

            <div class="flex flex-col space-y-4 mt-4">
                
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="w-full bg-[#566d46] hover:bg-[#455838] text-white font-semibold py-3.5 px-4 rounded-xl transition-colors shadow-lg text-[16px] tracking-wide flex items-center justify-center gap-2 group">
                        <svg class="w-5 h-5 transition-transform group-hover:-rotate-180 duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-gray-500 hover:text-[#d97d43] font-bold text-[14px] transition-colors underline underline-offset-4 decoration-2 decoration-gray-300 hover:decoration-[#d97d43]">
                        Log Out
                    </button>
                </form>
                
            </div>
            
        </div>
    </div>
</x-guest-layout>