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

        .inner-glass {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .text-sunset {
            background: linear-gradient(to right, #ff8a00, #da1b60);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 138, 0, 0.3);
            border-radius: 10px;
        }
        
        html {
            scroll-behavior: smooth;
        }
    </style>

    <div class="midnight-sunset min-h-screen">
        <x-slot name="header">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="font-black text-3xl text-white tracking-tighter">
                        {{ __('Panel Dashboard') }}
                    </h2>
                    <p class="text-[10px] font-black text-orange-500 uppercase tracking-[0.4em]">Edisi Premium Midnight</p>
                </div>
                
                <div class="flex flex-wrap justify-center gap-3">
                    @if(auth()->user()->group_id)
                        <button onclick="openModal('modalTambahTabungan')" class="bg-white/5 hover:bg-white/10 text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest border border-white/10 transition-all shadow-xl">
                            🎯 Usul Impian
                        </button>

                        @if(auth()->user()->role == 'bendahara')
                            <button onclick="openModal('modalTambahTagihan')" class="bg-orange-600 hover:bg-orange-500 text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-orange-600/20 transition-all">
                                + Tagihan
                            </button>
                            <button onclick="openModal('modalTambahSaldo')" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-emerald-600/20 transition-all">
                                + Saldo
                            </button>
                        @else
                            <button onclick="openModal('modalSetorUang')" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg transition-all">
                                💸 Lapor Setor
                            </button>
                            
                            <form action="{{ route('groups.leave') }}" method="POST" onsubmit="return confirm('Keluar dari grup ini?')">
                                @csrf
                                <button type="submit" class="bg-rose-900/30 hover:bg-rose-600 text-rose-500 hover:text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest border border-rose-500/20 transition-all">
                                    🚪 Keluar Grup
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </x-slot>

        <div class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                @if(auth()->user()->group_id == null)
                    <div class="premium-card p-16 rounded-[3.5rem] text-center border-white/5 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-500 via-rose-500 to-purple-600"></div>
                        <h2 class="text-6xl font-black text-white mb-4 tracking-tighter italic">Horizon <span class="text-sunset text-not-italic">Wallet</span></h2>
                        <p class="text-white/40 max-w-lg mx-auto mb-12 text-lg font-medium tracking-tight">Manajemen keuangan grup dengan estetika modern dan transparansi penuh.</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="inner-glass p-10 rounded-[2.5rem] transition-all hover:bg-white/5 group text-center">
                                <h3 class="text-2xl font-black text-white mb-6 uppercase tracking-widest">Buat Dompet</h3>
                                <form action="{{ route('groups.store') }}" method="POST" class="space-y-4"> 
                                    @csrf
                                    <input type="text" name="name" placeholder="Nama Grup Baru" class="w-full bg-black/50 border-white/5 text-white rounded-2xl py-4 px-6 focus:ring-orange-500 focus:border-orange-500 shadow-inner" required>
                                    <button type="submit" class="w-full py-4 bg-orange-600 hover:bg-orange-500 text-white font-black rounded-2xl shadow-xl transition-all uppercase">Buat Grup Baru</button>
                                </form>
                            </div>
                            <div class="inner-glass p-10 rounded-[2.5rem] transition-all hover:bg-white/5 group text-center">
                                <h3 class="text-2xl font-black text-white mb-6 uppercase tracking-widest">Gabung Grup</h3>
                                <form action="{{ route('groups.join') }}" method="POST" class="space-y-4"> 
                                    @csrf
                                    <input type="text" name="group_code" placeholder="Kode Akses (HRZ-XXXX)" class="w-full bg-black/50 border-white/5 text-white rounded-2xl py-4 px-6 focus:ring-purple-500 focus:border-purple-500 uppercase font-mono shadow-inner" required>
                                    <button type="submit" class="w-full py-4 bg-purple-600 hover:bg-purple-700 text-white font-black rounded-2xl shadow-xl transition-all uppercase">Gabung Sekarang</button>
                                </form>
                            </div>
                        </div>
                    </div>

                @else
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="premium-card p-8 rounded-[2.5rem] flex flex-col justify-center">
                            <span class="text-[10px] font-black text-orange-500 uppercase tracking-[0.5em] mb-2">Grup Aktif</span>
                            <h3 class="text-3xl font-black text-white tracking-tighter">{{ auth()->user()->group->name }}</h3>
                            <div class="mt-4 flex items-center gap-2">
                                <span class="bg-black px-3 py-1 rounded-lg text-xs font-mono text-orange-400 border border-white/5">{{ auth()->user()->group->group_code }}</span>
                                <span class="text-[10px] font-black text-white/30 uppercase tracking-widest">{{ auth()->user()->role }}</span>
                            </div>
                        </div>
                        <div class="premium-card p-8 rounded-[2.5rem] border-l-4 border-l-emerald-500">
                            <span class="text-[10px] font-black text-emerald-500 uppercase tracking-[0.4em]">Saldo Tersedia</span>
                            <h3 class="text-4xl font-black text-white mt-2 tracking-tighter">Rp {{ number_format($saldo, 0, ',', '.') }}</h3>
                        </div>
                        <div class="premium-card p-8 rounded-[2.5rem] border-l-4 border-l-rose-500">
                            <span class="text-[10px] font-black text-rose-500 uppercase tracking-[0.4em]">Total Pengeluaran</span>
                            <h3 class="text-4xl font-black text-white mt-2 tracking-tighter">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                        </div>
                    </div>

                    @if(auth()->user()->role == 'bendahara' && isset($deposits) && $deposits->where('status', 'pending')->count() > 0)
                        <div class="bg-indigo-600 p-6 rounded-3xl text-white shadow-2xl flex flex-col md:flex-row items-center justify-between gap-6 border border-white/10">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center border border-white/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <div>
                                    <h4 class="font-black uppercase tracking-widest text-sm">Konfirmasi Setoran ({{ $deposits->where('status', 'pending')->count() }})</h4>
                                    <p class="text-xs text-indigo-100 italic">Klik setujui untuk menambahkan laporan ke saldo utama.</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                @foreach($deposits->where('status', 'pending') as $dep)
                                    <div class="bg-black/20 px-4 py-3 rounded-2xl border border-white/5 flex items-center gap-4">
                                        <div class="text-xs">
                                            <p class="font-black text-white">{{ $dep->user->name }}</p>
                                            <p class="text-orange-400 font-bold">Rp{{ number_format($dep->amount) }}</p>
                                        </div>
                                        <form action="{{ route('deposit.approve', $dep->id) }}" method="POST">
                                            @csrf
                                            <button class="bg-white text-indigo-600 px-4 py-1.5 rounded-xl text-[10px] font-black uppercase shadow-lg hover:bg-emerald-500 hover:text-white transition-all">SETUJUI</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div id="section-tagihan" class="premium-card rounded-[2.5rem] overflow-hidden scroll-mt-24">
                            <div class="p-8 border-b border-white/5 bg-white/5">
                                <h3 class="text-xs font-black text-white/50 uppercase tracking-[0.3em]">Tagihan Wajib</h3>
                            </div>
                            <div class="p-8 space-y-4 max-h-[500px] overflow-y-auto custom-scroll">
                                @forelse($bills as $bill)
                                    <div class="flex justify-between items-center p-6 inner-glass rounded-[2rem] hover:bg-white/5 transition-all group">
                                        <div>
                                            <p class="font-black text-white uppercase italic tracking-tight group-hover:text-orange-500 transition-colors">{{ $bill->name }}</p>
                                            <p class="text-sm font-bold text-white/40">Rp {{ number_format($bill->amount) }}</p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            @if($bill->is_paid)
                                                <span class="text-[9px] font-black text-emerald-500 border border-emerald-500/30 px-3 py-1.5 rounded-xl uppercase tracking-widest shadow-[0_0_15px_rgba(16,185,129,0.1)]">LUNAS</span>
                                            @else
                                                @if(auth()->user()->role == 'bendahara')
                                                    <form action="{{ route('bills.pay', $bill->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="bg-orange-600 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg active:scale-95 transition-all">BAYAR</button>
                                                    </form>
                                                    <button onclick="openEditBillModal({{ $bill->id }}, '{{ $bill->name }}', {{ $bill->amount }})" class="p-2 text-white/30 hover:text-white transition-colors"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg></button>
                                                    <form action="{{ route('bills.destroy', $bill->id) }}" method="POST" onsubmit="return confirm('Hapus tagihan?')">@csrf @method('DELETE')<button type="submit" class="p-2 text-rose-500/30 hover:text-rose-500 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button></form>
                                                @else
                                                    <span class="text-[9px] font-black text-rose-500 uppercase tracking-widest italic opacity-60">BELUM BAYAR</span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center text-white/10 py-10 font-black uppercase tracking-widest italic">Belum ada tagihan aktif</p>
                                @endforelse
                            </div>
                        </div>

                        <div id="section-tabungan" class="premium-card rounded-[2.5rem] overflow-hidden scroll-mt-24">
                            <div class="p-8 border-b border-white/5 bg-white/5">
                                <h3 class="text-xs font-black text-white/50 uppercase tracking-[0.3em]">Tabungan Impian</h3>
                            </div>
                            <div class="p-8 space-y-8 max-h-[500px] overflow-y-auto custom-scroll">
                                @forelse($savings as $save)
                                    @php $persen = $save->target_amount > 0 ? ($save->current_amount / $save->target_amount) * 100 : 0; @endphp
                                    <div class="inner-glass p-8 rounded-[2.5rem] relative group hover:border-purple-500/40 transition-all">
                                        <div class="flex justify-between items-start mb-6">
                                            <div>
                                                <h4 class="font-black text-2xl text-white uppercase italic tracking-tighter">{{ $save->name }}</h4>
                                                <p class="text-xs font-bold text-white/30 uppercase tracking-widest">Target Grup</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-xl font-black text-orange-500 tracking-tighter">{{ round($persen) }}%</span>
                                                @if(auth()->user()->role == 'bendahara')
                                                    <form action="{{ route('savings.destroy', $save->id) }}" method="POST" onsubmit="return confirm('Hapus impian?')">@csrf @method('DELETE')<button type="submit" class="block text-[10px] text-rose-500 font-black uppercase tracking-widest mt-1">Hapus</button></form>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="w-full bg-black/50 rounded-full h-3 mb-4 overflow-hidden p-0.5 border border-white/5">
                                            <div class="bg-gradient-to-r from-orange-500 via-rose-500 to-purple-600 h-full rounded-full transition-all duration-1000" style="width: {{ $persen }}%"></div>
                                        </div>
                                        <div class="flex justify-between text-[10px] font-black text-white/40 uppercase tracking-widest">
                                            <span>Rp {{ number_format($save->current_amount) }}</span>
                                            <span class="text-purple-300">Target: Rp {{ number_format($save->target_amount) }}</span>
                                        </div>
                                        @if(auth()->user()->role == 'bendahara' && $persen < 100)
                                            <button onclick="openAddSavingModal({{ $save->id }}, '{{ $save->name }}')" class="mt-6 w-full py-3 bg-white hover:bg-orange-500 text-black hover:text-white text-[10px] font-black uppercase tracking-widest rounded-2xl transition-all shadow-xl">TAMBAH DANA</button>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-center text-white/10 py-10 font-black uppercase tracking-widest italic">Belum ada impian bersama</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- RIWAYAT TRANSAKSI --}}
                    <div id="section-riwayat" class="premium-card rounded-[3.5rem] overflow-hidden scroll-mt-24 border border-white/5 mt-8">
                        <div class="p-10 border-b border-white/5 bg-white/5 flex justify-between items-center">
                            <h3 class="text-xs font-black text-white/50 uppercase tracking-[0.4em]">Riwayat Transaksi</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-black/40 text-[10px] font-black uppercase tracking-widest text-white/20">
                                    <tr>
                                        <th class="py-6 px-10">Tanggal</th>
                                        {{-- KOLOM KETERANGAN DIHAPUS --}}
                                        <th class="py-6 px-10 text-right">Nominal</th>
                                        @if(auth()->user()->role == 'bendahara')<th class="py-6 px-10 text-right">Aksi</th>@endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    @forelse($recentTransactions as $trx)
                                        <tr class="hover:bg-white/5 transition-all group">
                                            <td class="py-6 px-10 text-xs text-white/30 font-bold uppercase tracking-tighter">{{ date('d M Y', strtotime($trx->date)) }}</td>
                                            {{-- ISI DATA KETERANGAN DIHAPUS --}}
                                            <td class="py-6 px-10 text-right">
                                                <span class="text-base font-black tracking-tighter {{ $trx->type == 'pemasukan' ? 'text-emerald-500' : 'text-rose-500' }}">
                                                    {{ $trx->type == 'pemasukan' ? '+' : '-' }} Rp{{ number_format($trx->amount, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            @if(auth()->user()->role == 'bendahara')
                                                <td class="py-6 px-10 text-right">
                                                    <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                                        @if($trx->type == 'pemasukan')
                                                            <button onclick="openEditIncomeModal({{ $trx->id }}, {{ $trx->amount }}, '{{ $trx->description }}')" class="p-2 text-white/20 hover:text-white transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                                                        @endif
                                                        <form action="{{ route('income.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Hapus log transaksi?')">@csrf @method('DELETE')<button type="submit" class="p-2 text-rose-500/30 hover:text-rose-500 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button></form>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        {{-- COLSPAN DIUBAH MENJADI 3 KARENA KOLOM BERKURANG --}}
                                        <tr><td colspan="3" class="text-center py-20 text-white/10 font-black uppercase tracking-widest italic">Belum ada riwayat transaksi</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(auth()->user()->group_id)
        
        <div id="modalSetorUang" class="fixed inset-0 bg-black/90 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-2xl p-4">
            <div class="bg-[#0c0c0c] w-full max-w-md p-10 rounded-[3rem] shadow-2xl transform scale-90 transition-transform duration-300 border border-white/5 relative">
                <h3 class="text-3xl font-black text-white mb-2 uppercase tracking-tighter italic">Lapor Setoran</h3>
                <p class="text-white/20 text-[10px] mb-8 font-black uppercase tracking-widest italic">Konfirmasi bendahara diperlukan</p>
                <form action="{{ route('deposit.submit') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-[10px] font-black text-white/30 uppercase tracking-[0.2em] ml-2">Jumlah Transfer (Rp)</label>
                            <input type="number" name="amount" class="w-full bg-black border-white/5 text-white rounded-2xl py-5 px-6 focus:ring-blue-500 shadow-inner text-xl font-black" placeholder="0" required>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-[10px] font-black text-white/30 uppercase tracking-[0.2em] ml-2">Catatan / Pesan</label>
                            <input type="text" name="note" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-6 focus:ring-blue-500 shadow-inner" placeholder="Msl: Bayar Kas Maret">
                        </div>
                    </div>
                    <div class="flex flex-col gap-3 mt-10">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black tracking-widest shadow-2xl transition-all uppercase">KIRIM LAPORAN</button>
                        <button type="button" onclick="closeModal('modalSetorUang')" class="text-white/20 font-black text-[10px] uppercase tracking-[0.4em] py-3 uppercase">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="modalTambahTabungan" class="fixed inset-0 bg-black/90 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-2xl p-4">
            <div class="bg-[#0c0c0c] w-full max-w-md p-10 rounded-[3rem] shadow-2xl transform scale-90 transition-transform duration-300 border border-white/5 relative">
                <h3 class="text-3xl font-black text-white mb-2 uppercase tracking-tighter italic text-sunset">Usul Impian</h3>
                <p class="text-white/20 text-[10px] mb-8 font-black uppercase tracking-widest italic">Rencana target bersama</p>
                <form action="{{ route('savings.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-[10px] font-black text-white/30 uppercase tracking-[0.2em] ml-2">Nama Impian</label>
                            <input type="text" name="name" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-6 focus:ring-purple-500 shadow-inner" placeholder="Msl: Beli Laptop Baru" required>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-[10px] font-black text-white/30 uppercase tracking-[0.2em] ml-2">Target Dana (Rp)</label>
                            <input type="number" name="target_amount" class="w-full bg-black border-white/5 text-white rounded-2xl py-5 px-6 focus:ring-purple-500 shadow-inner text-xl font-black" placeholder="0" required>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3 mt-10">
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-500 text-white py-5 rounded-2xl font-black tracking-widest shadow-2xl transition-all uppercase">SIMPAN USULAN</button>
                        <button type="button" onclick="closeModal('modalTambahTabungan')" class="text-white/20 font-black text-[10px] uppercase tracking-[0.4em] py-3 uppercase">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        @if(auth()->user()->role == 'bendahara')
            
            <div id="modalTambahSaldo" class="fixed inset-0 bg-black/90 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-2xl p-4">
                <div class="bg-[#0c0c0c] w-full max-w-md p-10 rounded-[3rem] transform scale-90 transition-transform duration-300 border border-white/5 relative">
                    <h3 class="text-3xl font-black text-white mb-8 uppercase italic tracking-tighter">Tambah Saldo</h3>
                    <form action="{{ route('income.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <input type="number" name="amount" class="w-full bg-black border-white/5 text-white rounded-2xl py-5 px-8 focus:ring-emerald-500 text-2xl font-black" placeholder="Nominal Rp" required>
                        <input type="text" name="description" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-8 focus:ring-emerald-500 shadow-inner" placeholder="Keterangan Pemasukan" required>
                        <div class="pt-6">
                            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-5 rounded-2xl font-black tracking-widest shadow-2xl transition-all uppercase">KONFIRMASI SALDO</button>
                            <button type="button" onclick="closeModal('modalTambahSaldo')" class="w-full text-white/20 font-black text-[10px] uppercase tracking-widest mt-4 uppercase">Batal</button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="modalTambahTagihan" class="fixed inset-0 bg-black/90 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-2xl p-4">
                <div class="bg-[#0c0c0c] w-full max-w-md p-10 rounded-[3rem] transform scale-90 transition-transform duration-300 border border-white/5 relative">
                    <h3 class="text-3xl font-black text-white mb-8 uppercase italic tracking-tighter">Buat Tagihan</h3>
                    <form action="{{ route('bills.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <input type="text" name="name" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-8 focus:ring-orange-500 shadow-inner" placeholder="Nama Tagihan" required>
                        <input type="number" name="amount" class="w-full bg-black border-white/5 text-white rounded-2xl py-5 px-8 focus:ring-orange-500 text-xl font-black shadow-inner" placeholder="Nominal per Anggota" required>
                        <div class="pt-6">
                            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-500 text-white py-5 rounded-2xl font-black tracking-widest shadow-2xl transition-all uppercase">EKSEKUSI TAGIHAN</button>
                            <button type="button" onclick="closeModal('modalTambahTagihan')" class="w-full text-white/20 font-black text-[10px] uppercase tracking-widest mt-4 uppercase">Batal</button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="modalIsiTabungan" class="fixed inset-0 bg-black/90 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-2xl p-4">
                <div class="bg-[#0c0c0c] w-full max-w-md p-10 rounded-[3rem] transform scale-90 transition-transform duration-300 border border-white/10 text-center">
                    <h3 class="text-3xl font-black text-white mb-1 uppercase italic tracking-tighter" id="savingTitle">Isi Tabungan</h3>
                    <p class="text-rose-500 text-[9px] font-black uppercase tracking-[0.3em] mb-10 italic">Peringatan: Saldo Kas Utama Akan Berkurang</p>
                    <form id="formAddSaving" method="POST">
                        @csrf
                        <input type="number" name="amount" class="w-full bg-black border-white/5 text-white rounded-3xl py-6 px-10 text-center text-4xl font-black mb-8 focus:ring-emerald-500" placeholder="0" required>
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-5 rounded-2xl font-black tracking-widest shadow-2xl transition-all uppercase">PINDAHKAN DANA</button>
                        <button type="button" onclick="closeModal('modalIsiTabungan')" class="text-white/20 font-black text-[10px] uppercase tracking-widest mt-6 uppercase">Batalkan Transaksi</button>
                    </form>
                </div>
            </div>

            <div id="modalEditIncome" class="fixed inset-0 bg-black/90 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-2xl p-4">
                <div class="bg-[#0c0c0c] w-full max-w-md p-10 rounded-[3rem] border border-white/5">
                    <h3 class="text-2xl font-black text-white mb-8 uppercase italic tracking-tighter">Edit Transaksi</h3>
                    <form id="formEditIncome" method="POST" class="space-y-5">
                        @csrf @method('PUT')
                        <input type="number" name="amount" id="editIncomeAmount" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-8 focus:ring-indigo-500 font-black" required>
                        <input type="text" name="description" id="editIncomeDescription" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-8 focus:ring-indigo-500" required>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-5 rounded-2xl font-black tracking-widest mt-6 shadow-xl uppercase">UPDATE DATA</button>
                        <button type="button" onclick="closeModal('modalEditIncome')" class="w-full text-white/20 font-black text-[10px] uppercase tracking-widest mt-4 uppercase">Batal</button>
                    </form>
                </div>
            </div>

            <div id="modalEditBill" class="fixed inset-0 bg-black/90 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-2xl p-4">
                <div class="bg-[#0c0c0c] w-full max-w-md p-10 rounded-[3rem] border border-white/5">
                    <h3 class="text-2xl font-black text-white mb-8 uppercase italic tracking-tighter">Ubah Tagihan</h3>
                    <form id="formEditBill" method="POST" class="space-y-5">
                        @csrf @method('PUT')
                        <input type="text" name="name" id="editBillName" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-8 focus:ring-orange-500 shadow-inner" required>
                        <input type="number" name="amount" id="editBillAmount" class="w-full bg-black border-white/5 text-white rounded-2xl py-4 px-8 focus:ring-orange-500 font-black shadow-inner" required>
                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-500 text-white py-5 rounded-2xl font-black tracking-widest mt-6 shadow-xl uppercase">SIMPAN PERUBAHAN</button>
                        <button type="button" onclick="closeModal('modalEditBill')" class="w-full text-white/20 font-black text-[10px] uppercase tracking-widest mt-4 uppercase">Batal</button>
                    </form>
                </div>
            </div>
        @endif
    @endif

    <script>
        function openModal(id) {
            const modalElement = document.getElementById(id);
            const modalContent = modalElement.querySelector('.transform');
            modalElement.classList.remove('hidden');
            setTimeout(() => {
                modalElement.classList.remove('opacity-0');
                modalContent.classList.remove('scale-90');
                document.body.style.overflow = 'hidden';
            }, 10);
        }

        function closeModal(id) {
            const modalElement = document.getElementById(id);
            const modalContent = modalElement.querySelector('.transform');
            modalElement.classList.add('opacity-0');
            modalContent.classList.add('scale-90');
            setTimeout(() => {
                modalElement.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }

        function openEditIncomeModal(id, amount, description) {
            document.getElementById('formEditIncome').action = '/income/' + id;
            document.getElementById('editIncomeAmount').value = amount;
            document.getElementById('editIncomeDescription').value = description;
            openModal('modalEditIncome');
        }

        function openEditBillModal(id, name, amount) {
            document.getElementById('formEditBill').action = '/bills/' + id;
            document.getElementById('editBillName').value = name;
            document.getElementById('editBillAmount').value = amount;
            openModal('modalEditBill');
        }

        function openAddSavingModal(id, name) {
            document.getElementById('formAddSaving').action = '/savings/' + id + '/add';
            document.getElementById('savingTitle').innerText = 'Tabungan: ' + name;
            openModal('modalIsiTabungan');
        }
    </script>
</x-app-layout>