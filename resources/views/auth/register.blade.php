<x-guest-layout>
    <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
            <div class="p-1 bg-gradient-to-br from-orange-500/20 to-purple-600/20 rounded-2xl border border-white/10 shadow-xl">
                <img src="{{ asset('images/logo.png') }}" 
                    alt="Horizon Wallet Logo" 
                    class="w-20 h-20 object-contain rounded-xl">
            </div>
        </div>
        
        <h2 class="text-2xl font-bold tracking-tight text-white">
            Buat Akun <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-400 to-purple-500">Baru</span>
        </h2>
        <p class="text-gray-400 text-sm mt-2">Bergabunglah dan mulai kelola keuangan bersama</p>
    </div>

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="text-xs font-semibold text-gray-400 uppercase ml-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="block mt-1 w-full bg-[#1a1a1a] border-gray-800 text-gray-200 focus:border-orange-500 focus:ring-orange-500 rounded-xl py-3 px-4 transition-all" 
                placeholder="Masukkan nama Anda">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="text-xs font-semibold text-gray-400 uppercase ml-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="block mt-1 w-full bg-[#1a1a1a] border-gray-800 text-gray-200 focus:border-orange-500 focus:ring-orange-500 rounded-xl py-3 px-4 transition-all" 
                placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="text-xs font-semibold text-gray-400 uppercase ml-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="block mt-1 w-full bg-[#1a1a1a] border-gray-800 text-gray-200 focus:border-purple-500 focus:ring-purple-500 rounded-xl py-3 px-4 transition-all" 
                placeholder="Minimal 8 karakter">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="text-xs font-semibold text-gray-400 uppercase ml-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="block mt-1 w-full bg-[#1a1a1a] border-gray-800 text-gray-200 focus:border-purple-500 focus:ring-purple-500 rounded-xl py-3 px-4 transition-all" 
                placeholder="Ulangi password Anda">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div>
            <label for="photo_profile" class="text-xs font-semibold text-gray-400 uppercase ml-1">Foto Profil (Opsional)</label>
            <input id="photo_profile" type="file" name="photo_profile"
                class="block mt-1 w-full text-sm text-gray-400 
                    file:mr-4 file:py-3 file:px-4 
                    file:rounded-l-xl file:border-0 
                    file:text-sm file:font-semibold 
                    file:bg-orange-500/10 file:text-orange-500 
                    hover:file:bg-orange-500/20 
                    bg-[#1a1a1a] border border-gray-800 rounded-xl transition-all cursor-pointer">
            <x-input-error :messages="$errors->get('photo_profile')" class="mt-2" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold rounded-xl shadow-lg shadow-orange-500/30 transition-all active:scale-[0.98]">
                Daftar Sekarang
            </button>
        </div>

        <div class="text-center pt-2">
            <p class="text-sm text-gray-500 italic">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-orange-400 font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>