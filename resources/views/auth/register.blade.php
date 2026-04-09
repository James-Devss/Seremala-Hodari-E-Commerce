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
            
            <div class="text-center mb-6">
                <h2 class="text-[28px] font-bold text-[#4a362c] mb-1 tracking-tight">Create Account</h2>
                <p class="text-gray-600 text-[14px] font-medium">Start your furniture shopping journey with us.</p>
            </div>

            <div class="text-center mt-2 mb-6 text-[14px]">
                <span class="text-gray-600 font-medium">Already have an account?</span>
                <a href="{{ route('login') }}" class="text-red-600 font-bold hover:text-red-700 transition ml-1">Login here</a>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <div class="relative flex items-center">
                        <div class="absolute left-3 bg-[#fcecdb] p-2 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#d97d43]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                        </div>
                        <input id="name" class="block w-full pl-14 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#566d46]/20 focus:border-[#566d46] bg-white text-gray-800 shadow-sm transition font-medium placeholder:text-gray-400 placeholder:font-normal text-[15px]" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Full Name" />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div>
                    <div class="relative flex items-center">
                        <div class="absolute left-4 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path></svg>
                        </div>
                        <input id="email" class="block w-full pl-14 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#566d46]/20 focus:border-[#566d46] bg-white text-gray-800 shadow-sm transition font-medium placeholder:text-gray-400 placeholder:font-normal text-[15px]" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Email Address" />
                    </div>
                    <p class="text-[13px] text-gray-500 mt-1 ml-1 font-medium">Enter your email address</p>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div>
                    <div class="relative flex items-center">
                        <div class="absolute left-3 bg-[#e8e6e3] p-2 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#8b7d75]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <input id="password" class="block w-full pl-14 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#566d46]/20 focus:border-[#566d46] bg-white text-gray-800 shadow-sm transition font-medium placeholder:text-gray-400 placeholder:font-normal text-[15px]" type="password" name="password" required autocomplete="new-password" placeholder="Password (Min. 8 chars)" />
                        
                        <button type="button" onclick="togglePassword('password', 'eye-reg', 'eye-slash-reg')" class="absolute right-4 text-gray-400 hover:text-[#566d46] focus:outline-none transition-colors">
                            <svg id="eye-reg" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg id="eye-slash-reg" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        </button>
                    </div>
                    <p class="text-[13px] text-gray-500 mt-1 ml-1 font-medium">Must be at least 8 characters</p>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div>
                    <div class="relative flex items-center">
                        <div class="absolute left-3 bg-[#e8e6e3] p-2 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#8b7d75]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <input id="password_confirmation" class="block w-full pl-14 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#566d46]/20 focus:border-[#566d46] bg-white text-gray-800 shadow-sm transition font-medium placeholder:text-gray-400 placeholder:font-normal text-[15px]" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password" />
                        
                        <button type="button" onclick="togglePassword('password_confirmation', 'eye-conf', 'eye-slash-conf')" class="absolute right-4 text-gray-400 hover:text-[#566d46] focus:outline-none transition-colors">
                            <svg id="eye-conf" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg id="eye-slash-conf" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-[#566d46] hover:bg-[#455838] text-white font-semibold py-3.5 px-4 rounded-xl transition-colors shadow-lg text-[16px] tracking-wide">
                        Register
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-[#faf9f6] text-gray-500 font-medium">Or continue with</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm text-[16px] font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#566d46]">
                        <svg class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Google
                    </a>
                </div>
            </div>
            
        </div>
    </div>

    <script>
        function togglePassword(inputId, eyeId, eyeSlashId) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.getElementById(eyeId);
            const eyeSlashIcon = document.getElementById(eyeSlashId);
            
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeSlashIcon.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeSlashIcon.classList.add('hidden');
            }
        }
    </script>
</x-guest-layout>