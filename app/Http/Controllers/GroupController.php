<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use Illuminate\Support\Str;

class GroupController extends Controller
{
    /**
     * Memproses pembuatan Grup Baru (Menjadi Bendahara)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $kodeUnik = 'HRZ-' . strtoupper(Str::random(5));

        $group = Group::create([
            'name' => $request->name,
            'group_code' => $kodeUnik,
        ]);

        // MENGGUNAKAN $request->user() AGAR IDE TIDAK ERROR
        $user = $request->user();
        
        $user->update([
            'group_id' => $group->id,
            'role' => 'bendahara',
        ]);

        return redirect()->route('dashboard')->with('success', 'Grup berhasil dibuat! Anda sekarang adalah Bendahara.');
    }

    /**
     * Memproses Bergabung ke Grup (Menjadi Anggota)
     */
    public function join(Request $request)
    {
        $request->validate([
            'group_code' => 'required|string',
        ]);

        $group = Group::where('group_code', $request->group_code)->first();

        if (!$group) {
            return back()->withErrors(['group_code' => 'Kode grup tidak ditemukan atau tidak valid.']);
        }

        // MENGGUNAKAN $request->user() AGAR IDE TIDAK ERROR
        $user = $request->user();
        
        $user->update([
            'group_id' => $group->id,
            'role' => 'anggota',
        ]);

        return redirect()->route('dashboard')->with('success', 'Berhasil bergabung dengan dompet bersama!');
    }
}