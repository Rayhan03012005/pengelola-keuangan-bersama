<x-guest-layout>
    <div class="text-center mb-10">
        <div class="flex justify-center mb-4">
            <div class="p-1 bg-gradient-to-br from-orange-500/20 to-purple-600/20 rounded-2xl border border-white/10 shadow-xl">
                <img src="{{ asset('images/logo.png') }}" 
                     alt="Horizon Wallet Logo" 
                     class="w-20 h-20 object-contain rounded-xl">
            </div>
        </div>
        
        <h2 class="text-3xl font-bold tracking-tight text-white">
            Horizon <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-400 to-purple-500">Wallet</span>
        </h2>
        <p class="text-gray-400 text-sm mt-2">Masuk ke pengelolaan keuangan bersama</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div>
            <label class="text-xs font-semibold text-gray-400 uppercase ml-1">Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                class="block mt-1 w-full bg-[#1a1a1a] border-gray-800 text-gray-200 focus:border-orange-500 focus:ring-orange-500 rounded-xl py-3 px-4 transition-all" 
                placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex justify-between">
                <label class="text-xs font-semibold text-gray-400 uppercase ml-1">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-purple-400 hover:text-purple-300 transition" href="{{ route('password.request') }}">Lupa sandi?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" required 
                class="block mt-1 w-full bg-[#1a1a1a] border-gray-800 text-gray-200 focus:border-purple-500 focus:ring-purple-500 rounded-xl py-3 px-4 transition-all" 
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="rounded bg-[#1a1a1a] border-gray-700 text-orange-500 focus:ring-orange-500" name="remember">
            <span class="ms-2 text-sm text-gray-400">Ingat saya</span>
        </div>

        <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold rounded-xl shadow-lg shadow-orange-500/30 transition-all active:scale-[0.98]">
            Masuk ke Akun
        </button>

        <div class="text-center pt-4">
            <p class="text-sm text-gray-500 italic">Belum punya akses? <a href="{{ route('register') }}" class="text-orange-400 font-semibold hover:underline">Daftar Gratis</a></p>
        </div>
    </form>
</x-guest-layout>