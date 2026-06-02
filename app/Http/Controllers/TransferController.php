<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function create()
    {
        $wallets = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->get();
        
        return view('transfers.create', compact('wallets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_wallet_id' => 'required|exists:wallets,id',
            'to_wallet_id' => 'required|exists:wallets,id|different:from_wallet_id',
            'amount' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
            'transfer_date' => 'required|date',
        ]);

        $user = Auth::user();
        
        // Cek kepemilikan dompet
        $fromWallet = Wallet::where('id', $request->from_wallet_id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        $toWallet = Wallet::where('id', $request->to_wallet_id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        // Cek saldo cukup
        if ($fromWallet->balance < $request->amount) {
            return back()->with('error', 'Saldo tidak mencukupi!');
        }

        DB::beginTransaction();
        
        try {
            // Ambil atau buat kategori "Transfer" (jika belum ada)
            $transferCategory = Category::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => 'Transfer',
                    'type' => 'expense'
                ],
                [
                    'icon' => 'fas fa-exchange-alt',
                    'is_default' => false
                ]
            );
            
            // 1. Catat pengeluaran dari dompet asal
            $outgoingTransaction = Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $fromWallet->id,
                'category_id' => $transferCategory->id,
                'type' => 'expense',
                'amount' => $request->amount,
                'description' => 'Transfer ke ' . $toWallet->name . ($request->description ? ' - ' . $request->description : ''),
                'transaction_date' => $request->transfer_date,
            ]);
            
            // 2. Catat pemasukan ke dompet tujuan
            $incomingTransaction = Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $toWallet->id,
                'category_id' => $transferCategory->id,
                'type' => 'income',
                'amount' => $request->amount,
                'description' => 'Transfer dari ' . $fromWallet->name . ($request->description ? ' - ' . $request->description : ''),
                'transaction_date' => $request->transfer_date,
            ]);
            
            // 3. Update saldo dompet
            $fromWallet->balance -= $request->amount;
            $fromWallet->save();
            
            $toWallet->balance += $request->amount;
            $toWallet->save();
            
            DB::commit();
            
            return redirect()->route('transactions.index')
                ->with('success', "Transfer Rp " . number_format($request->amount, 0, ',', '.') . 
                    " dari {$fromWallet->name} ke {$toWallet->name} berhasil!");
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}