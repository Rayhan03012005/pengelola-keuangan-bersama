<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Horizon Wallet') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <style>
            /* Efek scroll halus saat klik menu navigasi */
            html {
                scroll-behavior: smooth;
            }
            /* Memberikan jarak agar konten tidak tertutup Top Nav saat melompat */
            [id^="section-"] {
                scroll-margin-top: 5rem;
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-100 dark:bg-gray-900 overflow-x-hidden">
            
            <aside 
                class="bg-gray-800 dark:bg-[#0c0c0c] border-r border-gray-700 text-white w-64 fixed inset-y-0 left-0 transform transition-transform duration-300 ease-in-out z-50 shadow-xl"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            >
                <div class="py-4 px-6 border-b border-gray-700 dark:border-white/5 mt-2 flex justify-between items-center">
                    <div class="flex items-center">
                        @if(Auth::user()->photo_profile)
                            <img class="h-10 w-10 rounded-full object-cover border-2 border-orange-500" src="{{ asset('storage/' . Auth::user()->photo_profile) }}" alt="User">
                        @else
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-orange-500 to-purple-600 text-white flex items-center justify-center font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="ml-3">
                            <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-orange-400 uppercase tracking-wider font-semibold">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    <button @click="sidebarOpen = false" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <nav class="mt-6">
                    <span class="text-xs font-bold text-gray-500 uppercase px-6 tracking-wider">Menu Utama</span>
                    
                    <a href="{{ route('dashboard') }}" class="flex items-center mt-3 py-3 px-6 {{ request()->routeIs('dashboard') ? 'bg-orange-500/10 text-orange-500 border-r-4 border-orange-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="mx-3 font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('history') }}" @click="sidebarOpen = false" class="flex items-center mt-1 py-3 px-6 {{ request()->routeIs('history') ? 'bg-orange-500/10 text-orange-500 border-r-4 border-orange-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span class="mx-3 font-medium">History</span>
                    </a>

                    <a href="#section-tagihan" @click="sidebarOpen = false" class="flex items-center mt-1 py-3 px-6 text-gray-400 hover:bg-gray-800 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="mx-3 font-medium">Tagihan Wajib</span>
                    </a>

                    <a href="#section-tabungan" @click="sidebarOpen = false" class="flex items-center mt-1 py-3 px-6 text-gray-400 hover:bg-gray-800 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        <span class="mx-3 font-medium">Tabungan Impian</span>
                    </a>

                    <div class="my-4 border-t border-gray-700 dark:border-white/5 mx-6"></div>
                    <span class="text-xs font-bold text-gray-500 uppercase px-6 tracking-wider">Pengaturan</span>

                    <a href="{{ route('profile.edit') }}" class="flex items-center mt-3 py-3 px-6 {{ request()->routeIs('profile.edit') ? 'bg-indigo-500/10 text-indigo-400 border-r-4 border-indigo-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="mx-3 font-medium">Profil Saya</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center py-3 px-6 text-rose-500 hover:bg-rose-500/10 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span class="mx-3 font-medium">Keluar</span>
                        </button>
                    </form>
                </nav>
            </aside>

            <div 
                x-show="sidebarOpen" 
                @click="sidebarOpen = false" 
                class="fixed inset-0 bg-black/50 z-40 transition-opacity duration-300"
                x-transition:enter="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="opacity-100"
                x-transition:leave-end="opacity-0"
            ></div>

            <div 
                class="flex-1 flex flex-col transition-all duration-300 min-h-screen"
                :class="sidebarOpen ? 'lg:ml-64' : 'ml-0'"
            >
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-white dark:bg-[#0c0c0c] shadow border-b border-gray-100 dark:border-white/5">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1 p-4 sm:p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>