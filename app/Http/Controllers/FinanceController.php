<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Bill;
use App\Models\Saving;
use App\Models\Deposit;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    /**
     * Tampilan Utama Dashboard Finance
     */
    public function index(Request $request)
    {
        // Menggunakan Auth::user() untuk menghindari error deteksi tipe di VS Code
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        $groupId = $user->group_id;

        if (!$groupId) {
            return view('dashboard');
        }

        // 1. Ambil data tagihan, tabungan, dan setoran (Deposit) pending
        $bills = Bill::where('group_id', $groupId)->get();
        $savings = Saving::where('group_id', $groupId)->get();
        
        // Deposits diambil untuk ditampilkan ke Bendahara agar bisa dikonfirmasi
        $deposits = Deposit::where('group_id', $groupId)->with('user')->get();

        // 2. Hitung Saldo
        $totalPemasukan = Transaction::where('group_id', $groupId)
                            ->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = Transaction::where('group_id', $groupId)
                            ->where('type', 'pengeluaran')->sum('amount');
        
        $saldo = $totalPemasukan - $totalPengeluaran;

        // 3. Ambil riwayat transaksi terakhir
        $recentTransactions = Transaction::where('group_id', $groupId)
                                ->orderBy('date', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'bills', 
            'savings', 
            'saldo', 
            'totalPengeluaran', 
            'recentTransactions', 
            'deposits'
        ));
    }

    /**
     * --- FITUR SALDO / PEMASUKAN ---
     */
    public function addIncome(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        Transaction::create([
            'group_id' => Auth::user()->group_id,
            'type' => 'pemasukan',
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => now(),
        ]);

        return back()->with('success', 'Saldo berhasil ditambahkan!');
    }

    public function updateIncome(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update([
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroyIncome($id)
    {
        Transaction::findOrFail($id)->delete();
        return back()->with('success', 'Transaksi berhasil dihapus!');
    }

    /**
     * --- FITUR TAGIHAN ---
     */
    public function storeBill(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
        ]);

        Bill::create([
            'group_id' => Auth::user()->group_id,
            'name' => $request->name,
            'amount' => $request->amount,
            'is_paid' => false,
        ]);

        return back()->with('success', 'Tagihan berhasil dibuat!');
    }

    public function payBill($id)
    {
        $bill = Bill::findOrFail($id);
        
        Transaction::create([
            'group_id' => $bill->group_id,
            'type' => 'pengeluaran',
            'amount' => $bill->amount,
            'description' => 'Pembayaran: ' . $bill->name,
            'date' => now(),
        ]);

        $bill->update(['is_paid' => true]);

        return back()->with('success', 'Tagihan telah dibayar!');
    }

    public function updateBill(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
        ]);

        $bill = Bill::findOrFail($id);
        $bill->update([
            'name' => $request->name,
            'amount' => $request->amount,
        ]);

        return back()->with('success', 'Tagihan berhasil diperbarui!');
    }

    public function destroyBill($id)
    {
        Bill::findOrFail($id)->delete();
        return back()->with('success', 'Tagihan berhasil dihapus!');
    }

    /**
     * --- FITUR TABUNGAN IMPIAN ---
     */
    public function storeSaving(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
        ]);

        Saving::create([
            'group_id' => Auth::user()->group_id,
            'name' => $request->name,
            'target_amount' => $request->target_amount,
            'current_amount' => 0,
        ]);

        return back()->with('success', 'Impian baru telah ditambahkan!');
    }

    public function addSavingAmount(Request $request, $id)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);
        
        $saving = Saving::findOrFail($id);
        $saving->increment('current_amount', $request->amount);

        Transaction::create([
            'group_id' => $saving->group_id,
            'type' => 'pengeluaran',
            'amount' => $request->amount,
            'description' => 'Menabung untuk: ' . $saving->name,
            'date' => now(),
        ]);

        return back()->with('success', 'Saldo berhasil dipindahkan ke tabungan!');
    }

    public function destroySaving($id)
    {
        Saving::findOrFail($id)->delete();
        return back()->with('success', 'Impian telah dihapus.');
    }

    /**
     * --- FITUR 1: SETORAN ANGGOTA (Input Laporan) ---
     */
    public function submitDeposit(Request $request) 
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'note' => 'nullable|string|max:255'
        ]);

        Deposit::create([
            'user_id' => Auth::id(),
            'group_id' => Auth::user()->group_id,
            'amount' => $request->amount,
            'note' => $request->note,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Laporan setoran dikirim! Menunggu konfirmasi bendahara.');
    }

    /**
     * --- FITUR 1: KONFIRMASI SETORAN (Oleh Bendahara) ---
     */
    public function approveDeposit($id) 
    {
        $deposit = Deposit::findOrFail($id);

        // Buat transaksi resmi
        Transaction::create([
            'group_id' => $deposit->group_id,
            'type' => 'pemasukan',
            'amount' => $deposit->amount,
            'description' => 'Setoran: ' . $deposit->user->name . ($deposit->note ? ' (' . $deposit->note . ')' : ''),
            'date' => now(),
        ]);

        // Hapus laporan deposit karena sudah jadi transaksi resmi
        $deposit->delete();

        return back()->with('success', 'Setoran disetujui dan saldo bertambah!');
    }

    /**
     * --- FITUR 4: KELUAR GRUP ---
     */
    public function leaveGroup() 
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role == 'bendahara') {
            return back()->with('error', 'Bendahara tidak bisa keluar grup langsung. Hapus grup atau serahkan jabatan dulu.');
        }

        $user->update([
            'group_id' => null, 
            'role' => 'anggota' 
        ]);

        return redirect()->route('dashboard')->with('success', 'Anda telah keluar dari grup.');
    }
/**
     * Halaman Khusus Riwayat Transaksi Lengkap
     */
    public function history(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $groupId = $user->group_id;

        if (!$groupId) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memiliki grup.');
        }

        // Ambil SEMUA data transaksi grup ini, urutkan dari yang terbaru
        $transactions = Transaction::where('group_id', $groupId)
                                ->orderBy('date', 'desc')
                                ->get(); 

        return view('history', compact('transactions'));
    }

}