<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

        <title>{{ config('app.name', 'Seremala Hodari') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900 relative flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-grow">
                {{ $slot }}
            </main>

            <footer class="bg-[#4a362c] text-white py-12 border-t border-[#3a2a22] mt-auto">
                <div class="max-w-[1400px] mx-auto px-4 text-center">
                    <h2 class="text-2xl font-bold tracking-wide mb-4">Seremala Hodari</h2>
                    <p class="text-gray-300 text-sm mb-6">Master craftsmanship from Nairobi to your home.</p>
                    <p class="text-gray-400 text-xs">&copy; 2026 Seremala Hodari Furnitures. All rights reserved.</p>
                </div>
            </footer>

            @if(!Auth::check() || Auth::user()->email !== 'admin@seremalahodari.com')
                <div class="fixed bottom-8 right-8 z-50 flex flex-col items-end group">
                    
                    <div class="mb-2 px-4 py-2 bg-gray-900 text-white text-xs font-bold rounded-xl shadow-lg opacity-0 transform translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 pointer-events-none">
                        Chat with Support
                    </div>

                    @auth
                        <a href="{{ route('messages.index') }}" class="relative bg-[#566d46] hover:bg-[#425436] text-white w-16 h-16 rounded-full flex items-center justify-center shadow-2xl transition-transform duration-300 hover:scale-110 focus:outline-none focus:ring-4 focus:ring-[#566d46]/30">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                            
                            <span class="absolute top-0 right-0 flex h-4 w-4">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-[#566d46]"></span>
                            </span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="relative bg-[#566d46] hover:bg-[#425436] text-white w-16 h-16 rounded-full flex items-center justify-center shadow-2xl transition-transform duration-300 hover:scale-110 focus:outline-none focus:ring-4 focus:ring-[#566d46]/30">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                        </a>
                    @endauth
                    
                </div>
            @endif
            
        </div>
    </body>
</html>