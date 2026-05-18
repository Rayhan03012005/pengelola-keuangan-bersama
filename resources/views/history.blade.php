<x-app-layout>
    {{-- CSS Khusus Desain Midnight Sunset --}}
    <style>
        .midnight-sunset {
            background-color: #0c0c16;
            background-image: 
                radial-gradient(at 0% 0%, rgba(255, 128, 8, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(121, 40, 202, 0.15) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(218, 27, 96, 0.1) 0px, transparent 50%);
            background-attachment: fixed;
        }
        .premium-card {
            background: rgba(17, 17, 17, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.03);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
    </style>

    <div class="midnight-sunset min-h-screen pb-12">
        <x-slot name="header">
            <div class="flex justify-between items-center py-2">
                <div>
                    <h2 class="font-black text-3xl text-white tracking-tighter">
                        {{ __('Buku Besar') }}
                    </h2>
                    <p class="text-[10px] font-black text-orange-500 uppercase tracking-[0.4em]">Riwayat Transaksi Lengkap</p>
                </div>
                <a href="{{ route('dashboard') }}" class="bg-white/5 hover:bg-white/10 text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest border border-white/10 transition-all shadow-xl">
                    ← KEMBALI
                </a>
            </div>
        </x-slot>

        <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="premium-card rounded-[3.5rem] overflow-hidden border border-white/5">
                <div class="p-10 border-b border-white/5 bg-white/5 flex justify-between items-center">
                    <h3 class="text-xs font-black text-white/50 uppercase tracking-[0.4em]">Log Transaksi Grup</h3>
                    <span class="text-xs font-bold text-orange-400">{{ $transactions->count() }} Data Tercatat</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-black/40 text-[10px] font-black uppercase tracking-widest text-white/20">
                            <tr>
                                {{-- Kolom Tanggal Sudah Dihapus --}}
                                <th class="py-6 px-10">Keterangan</th>
                                <th class="py-6 px-10 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-white/5 transition-all">
                                    {{-- Kolom Isi Tanggal Sudah Dihapus --}}
                                    <td class="py-6 px-10 text-sm font-black text-white uppercase tracking-tight">{{ $trx->description }}</td>
                                    <td class="py-6 px-10 text-right">
                                        <span class="text-lg font-black tracking-tighter {{ $trx->type == 'pemasukan' ? 'text-emerald-500' : 'text-rose-500' }}">
                                            {{ $trx->type == 'pemasukan' ? '+' : '-' }} Rp{{ number_format($trx->amount, 0, ',', '.') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                {{-- Colspan diubah dari 3 menjadi 2 karena sekarang hanya ada 2 kolom --}}
                                <tr><td colspan="2" class="text-center py-20 text-white/10 font-black uppercase tracking-widest italic">Belum ada riwayat transaksi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>