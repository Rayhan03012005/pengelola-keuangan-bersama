<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Horizon Wallet</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
        }
    </script>
    <style>
        .hero-bg {
            background: linear-gradient(135deg, #1a0f1f 0%, #2c1a2b 50%, #4a2c1a 100%);
        }
        .sunset-gradient {
            background: linear-gradient(90deg, #f59e0b, #ec4899, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glow-sunset {
            box-shadow: 0 0 40px rgba(245, 158, 11, 0.5);
        }
    </style>
</head>
<body class="bg-zinc-950 font-inter text-slate-200 min-h-screen overflow-x-hidden">

    <!-- Navbar -->
    <nav class="bg-black/70 backdrop-blur-lg border-b border-orange-500/30 fixed top-0 w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <!-- Logo Gambar -->
                <img src="{{ asset('images/logo.png') }}" 
                    alt="Horizon Wallet Logo" 
                    class="w-20 h-20 object-contain">

                <h1 class="text-3xl font-bold tracking-tighter ">
                    Horizon Wallet
                </h1>
            </div>
			
            <div class="flex items-center gap-6">
                <a href="{{ route('login') }}"
                class="px-6 py-2.5 border border-orange-500 text-orange-400 hover:bg-orange-500 hover:text-white rounded-2xl transition-all duration-300">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                class="px-6 py-2.5 border border-orange-500 text-orange-400 hover:bg-orange-500 hover:text-white rounded-2xl transition-all duration-300">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </nav>
<!--<section class="py-20 bg-white">
    Hero Section -->
    <section class="py-20 bg-gradient-to-b from-zinc-900 via-orange-950 to-zinc-950">
        
        <div class="max-w-5xl mx-auto px-6 text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-orange-500/30 text-orange-400 text-sm font-medium px-5 py-2 rounded-full mb-8">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                </span>
                Keuangan Modern
            </div>

            <h2 class="text-5xl md:text-6xl font-bold tracking-tighter leading-tight mb-6">
                Kelola Keuangan<br>
                <span class=>
                    Bersama di Horizon
                </span>
            </h2>

            <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10">
                Platform bersama untuk mencatat pengeluaran, membagi tagihan, melihat laporan real-time, 
                dan mengelola keuangan keluarga / kelompok dengan transparan dan aman.
            </p>

            <div class="flex justify-center gap-4">
                <a href="{{ route('login') }}"
                    class="px-8 py-4 bg-orange-500 hover:bg-amber-500 text-white font-semibold text-lg rounded-3xl shadow-xl glow-sunset transition-all hover:scale-105">
                    Masuk ke Akun
                </a>
                <a href="{{ route('register') }}"
                    class="px-8 py-4 bg-orange-500 hover:bg-amber-500 text-white font-semibold text-lg rounded-3xl shadow-xl glow-sunset transition-all hover:scale-105">
                    Buat Akun Baru
                </a>
            </div>

            <div class="mt-12 text-sm text-slate-500 flex items-center justify-center gap-8">
                <div>🔒 Aman &amp; Terenkripsi</div>
                <div>⚡ Real-time Sync</div>
                <div>👥 Multi User</div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-20 bg-black">
        <div class="max-w-6xl mx-auto px-6">
            <h3 class="text-center text-3xl font-semibold mb-12 text-white">Fitur Unggulan</h3>
        
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl border border-orange-500/20 hover:border-orange-500 transition-all group bg-gradient-to-br from-zinc-900 to-zinc-800">
                    <div class="w-14 h-14 bg-orange-500/10 text-orange-400 rounded-2xl flex items-center justify-center text-4xl mb-6 group-hover:scale-110 transition">📊</div>
                    <h4 class="text-2xl font-semibold mb-3">Transaksi Bersama</h4>
                    <p class="text-slate-400">Catat pengeluaran dan pemasukan bersama dengan mudah.</p>
                </div>

                <div class="p-8 rounded-3xl border border-orange-500/20 hover:border-orange-500 transition-all group bg-gradient-to-br from-zinc-900 to-zinc-800">
                    <div class="w-14 h-14 bg-pink-500/10 text-pink-400 rounded-2xl flex items-center justify-center text-4xl mb-6 group-hover:scale-110 transition">📈</div>
                    <h4 class="text-2xl font-semibold mb-3">Laporan Analitik</h4>
                    <p class="text-slate-400">Grafik cantik, ringkasan bulanan, dan insight otomatis.</p>
                </div>

                <div class="p-8 rounded-3xl border border-orange-500/20 hover:border-orange-500 transition-all group bg-gradient-to-br from-zinc-900 to-zinc-800">
                    <div class="w-14 h-14 bg-purple-500/10 text-purple-400 rounded-2xl flex items-center justify-center text-4xl mb-6 group-hover:scale-110 transition">👥</div>
                    <h4 class="text-2xl font-semibold mb-3">Pembagian Adil</h4>
                    <p class="text-slate-400">Hitung otomatis berapa yang harus dibayar tiap orang.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black py-10 border-t border-orange-500/20">
        <div class="max-w-6xl mx-auto px-6 text-center text-slate-500">
            © 2026 Horizon Wallet • Dibuat dengan ❤️ untuk transparansi keuangan
        </div>
    </footer>

</body>
</html>