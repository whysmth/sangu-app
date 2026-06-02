<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $wallets = Wallet::where('user_id', Auth::id())->get();
        return view('wallets.index', compact('wallets'));
    }

    public function create()
    {
        return view('wallets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,ewallet',
            'balance' => 'nullable|integer|min:0',
        ]);

        Wallet::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'type' => $request->type,
            'balance' => $request->balance ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil ditambahkan!');
    }

    public function edit(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }
        return view('wallets.edit', compact('wallet'));
    }

    public function update(Request $request, Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,ewallet',
        ]);

        $wallet->update($request->only('name', 'type'));

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil diupdate!');
    }

    public function destroy(Wallet $wallet)
    {
        if ($wallet->user_id !== Auth::id()) {
            abort(403);
        }

        if ($wallet->balance > 0) {
            return back()->with('error', 'Tidak bisa menghapus dompet yang masih memiliki saldo!');
        }

        if ($wallet->transactions()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus dompet yang sudah memiliki transaksi!');
        }

        $wallet->delete();

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil dihapus!');
    }
}