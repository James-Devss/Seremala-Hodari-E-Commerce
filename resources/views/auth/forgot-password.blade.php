<x-guest-layout>
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-cover bg-no-repeat bg-center bg-gray-900" style="background-image: url('{{ asset('images/background.png') }}');">
        
        <div class="absolute inset-0 bg-black/20 backdrop-blur-[2px]"></div>

        <a href="/" class="absolute top-6 left-6 md:top-8 md:left-8 z-20 flex items-center space-x-3 group">
            <div class="bg-white/80 backdrop-blur-md p-2 rounded-xl shadow-lg border border-white/40 transition-all duration-300 group-hover:bg-white group-hover:scale-105">
                <img src="{{ asset('images/logo.png') }}" alt="Seremala Hodari Logo" class="w-12 h-12 object-cover rounded-lg">
            </div>
            <h1 class="text-white text-xl md:text-2xl font-bold tracking-wide drop-shadow-md transition-colors group-hover:text-gray-100">Seremala Hodari</h1>
        </a>

        <div class="relative z-10 w-full max-w-[440px] bg-[#faf9f6]/95 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-white/60 mx-4 max-h-[90vh] overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:bg-gray-300 [&::-webkit-scrollbar-thumb]:rounded-full">
            
            <div class="w-16 h-16 bg-[#fcecdb] rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner border border-[#f5d9c3]">
                <svg class="w-8 h-8 text-[#d97d43]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"></path>
                </svg>
            </div>

            <div class="text-center mb-6">
                <h2 class="text-[26px] font-bold text-[#4a362c] mb-2 tracking-tight">Reset Password</h2>
                <p class="text-gray-600 text-[14px] font-medium leading-relaxed px-2">
                    Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.
                </p>
            </div>

            <x-auth-session-status class="mb-6 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-semibold text-center" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <div class="relative flex items-center">
                        <div class="absolute left-4 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path></svg>
                        </div>
                        <input id="email" class="block w-full pl-14 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#566d46]/20 focus:border-[#566d46] bg-white text-gray-800 shadow-sm transition font-medium placeholder:text-gray-400 placeholder:font-normal text-[15px]" type="email" name="email" :value="old('email')" required autofocus placeholder="Enter your registered email" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-center" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-[#566d46] hover:bg-[#455838] text-white font-semibold py-3.5 px-4 rounded-xl transition-colors shadow-lg text-[16px] tracking-wide flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Send Reset Link
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <a href="{{ route('login') }}" class="text-[14px] font-bold text-gray-500 hover:text-[#4a362c] transition-colors flex items-center justify-center gap-1.5 group">
                    <svg class="w-4 h-4 transform transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Wait, I remember my password
                </a>
            </div>
            
        </div>
    </div>
</x-guest-layout>