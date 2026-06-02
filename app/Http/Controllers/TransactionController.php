<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with(['wallet', 'category'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $wallets = Wallet::where('user_id', Auth::id())->where('is_active', true)->get();
        $categories = Category::where('user_id', Auth::id())
            ->orWhere('is_default', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        
        return view('transactions.create', compact('wallets', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        DB::beginTransaction();
        
        try {
            // Buat transaksi
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'wallet_id' => $request->wallet_id,
                'category_id' => $request->category_id,
                'type' => $request->type,
                'amount' => $request->amount,
                'description' => $request->description,
                'transaction_date' => $request->transaction_date,
            ]);

            // Update saldo dompet
            $wallet = Wallet::find($request->wallet_id);
            
            if ($request->type == 'income') {
                $wallet->balance += $request->amount;
            } else {
                $wallet->balance -= $request->amount;
            }
            $wallet->save();

            DB::commit();
            
            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi berhasil dicatat!');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }
        
        $wallets = Wallet::where('user_id', Auth::id())->where('is_active', true)->get();
        $categories = Category::where('user_id', Auth::id())
            ->orWhere('is_default', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        
        return view('transactions.edit', compact('transaction', 'wallets', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        DB::beginTransaction();
        
        try {
            // Kembalikan saldo lama terlebih dahulu
            $oldWallet = Wallet::find($transaction->wallet_id);
            if ($transaction->type == 'income') {
                $oldWallet->balance -= $transaction->amount;
            } else {
                $oldWallet->balance += $transaction->amount;
            }
            $oldWallet->save();

            // Update transaksi
            $transaction->update([
                'wallet_id' => $request->wallet_id,
                'category_id' => $request->category_id,
                'type' => $request->type,
                'amount' => $request->amount,
                'description' => $request->description,
                'transaction_date' => $request->transaction_date,
            ]);

            // Update saldo baru
            $newWallet = Wallet::find($request->wallet_id);
            if ($request->type == 'income') {
                $newWallet->balance += $request->amount;
            } else {
                $newWallet->balance -= $request->amount;
            }
            $newWallet->save();

            DB::commit();
            
            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi berhasil diupdate!');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        DB::beginTransaction();
        
        try {
            // Kembalikan saldo dompet
            $wallet = Wallet::find($transaction->wallet_id);
            if ($transaction->type == 'income') {
                $wallet->balance -= $transaction->amount;
            } else {
                $wallet->balance += $transaction->amount;
            }
            $wallet->save();

            // Hapus transaksi
            $transaction->delete();

            DB::commit();
            
            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi berhasil dihapus!');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}