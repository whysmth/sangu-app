<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Total saldo semua dompet
        $totalBalance = Wallet::where('user_id', $user->id)->sum('balance');
        
        // Pemasukan bulan ini
        $incomeThisMonth = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');
        
        // Pengeluaran bulan ini
        $expenseThisMonth = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');
        
        // 5 transaksi terbaru
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->with(['wallet', 'category'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Saldo per dompet
        $wallets = Wallet::where('user_id', $user->id)->get();
        
        // Tambahkan variabel untuk debugging (opsional, bisa dihapus nanti)
        // dd($totalBalance, $incomeThisMonth, $expenseThisMonth, $wallets, $recentTransactions);
        
        return view('dashboard', compact('totalBalance', 'incomeThisMonth', 'expenseThisMonth', 'recentTransactions', 'wallets'));
    }
}