<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\FinanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD
Route::get('/dashboard', [FinanceController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // --- Rute Profile ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');

    // --- Rute Grup (Bendahara & Anggota) ---
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::post('/groups/join', [GroupController::class, 'join'])->name('groups.join');

    // --- Rute Keuangan (Horizon Wallet) ---
    
    // Pemasukan / Saldo
    Route::post('/income', [FinanceController::class, 'addIncome'])->name('income.store');
    Route::put('/income/{id}', [FinanceController::class, 'updateIncome'])->name('income.update');
    Route::delete('/income/{id}', [FinanceController::class, 'destroyIncome'])->name('income.destroy');

    // Tagihan Wajib
    Route::post('/bills', [FinanceController::class, 'storeBill'])->name('bills.store');
    Route::post('/bills/{id}/pay', [FinanceController::class, 'payBill'])->name('bills.pay');
    Route::put('/bills/{id}', [FinanceController::class, 'updateBill'])->name('bills.update');
    Route::delete('/bills/{id}', [FinanceController::class, 'destroyBill'])->name('bills.destroy');

    Route::post('/savings', [FinanceController::class, 'storeSaving'])->name('savings.store');
Route::post('/savings/{id}/add', [FinanceController::class, 'addSavingAmount'])->name('savings.add');
Route::delete('/savings/{id}', [FinanceController::class, 'destroySaving'])->name('savings.destroy');

// Fitur Setoran
Route::post('/deposit', [FinanceController::class, 'submitDeposit'])->name('deposit.submit');
Route::post('/deposit/{id}/approve', [FinanceController::class, 'approveDeposit'])->name('deposit.approve');

// Fitur Keluar Grup
Route::post('/groups/leave', [FinanceController::class, 'leaveGroup'])->name('groups.leave');

// Update Fitur Saving (Agar anggota bisa akses storeSaving) - Ubah di Controller jika perlu
Route::post('/savings', [FinanceController::class, 'storeSaving'])->name('savings.store');

Route::get('/history', [App\Http\Controllers\FinanceController::class, 'history'])->name('history');

});

require __DIR__.'/auth.php';