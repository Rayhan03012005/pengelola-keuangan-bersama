<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Horizon Wallet - Masuk</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-200">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 bg-[#050505] overflow-hidden relative">
            
            <div class="absolute -top-[550px] left-1/2 -translate-x-1/2 w-[1400px] h-[1000px] rounded-full pointer-events-none opacity-90"
                 style="background: radial-gradient(circle, #251810 0%, #1a100a 40%, rgba(5,5,5,0) 80%); filter: blur(80px);">
            </div>
            
            <div class="relative z-10 w-full sm:max-w-md mt-6 px-8 py-10 bg-[#0c0c0c]/80 backdrop-blur-2xl shadow-2xl shadow-black/30 overflow-hidden sm:rounded-[2rem] border border-white/5">
                {{ $slot }}
            </div>

            <div class="relative z-10 mt-12 flex items-center gap-2 text-xs text-gray-600 uppercase tracking-widest">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-950" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Aman & Terenkripsi</span>
            </div>
        </div>
    </body>
</html>