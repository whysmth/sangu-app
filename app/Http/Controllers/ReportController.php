<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function data(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }
        
        // Set default tanggal jika tidak ada
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-d'));
        
        // Pastikan format tanggal benar
        $startDate = date('Y-m-d', strtotime($startDate));
        $endDate = date('Y-m-d', strtotime($endDate));
        
        // ========== PEMASUKAN PER KATEGORI ==========
        $incomeData = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get();
        
        $incomeByCategory = [];
        $totalIncome = 0;
        foreach ($incomeData as $item) {
            if ($item->category) {
                $incomeByCategory[] = [
                    'category' => $item->category->name,
                    'total' => (int) $item->total,
                    'icon' => $item->category->icon
                ];
                $totalIncome += $item->total;
            }
        }
        
        // ========== PENGELUARAN PER KATEGORI ==========
        $expenseData = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get();
        
        $expenseByCategory = [];
        $totalExpense = 0;
        foreach ($expenseData as $item) {
            if ($item->category) {
                $expenseByCategory[] = [
                    'category' => $item->category->name,
                    'total' => (int) $item->total,
                    'icon' => $item->category->icon
                ];
                $totalExpense += $item->total;
            }
        }
        
        // ========== TREN BULANAN (6 BULAN TERAKHIR) ==========
        $sixMonthsAgo = date('Y-m-01', strtotime('-5 months'));
        
        $trendData = Transaction::where('user_id', $user->id)
            ->whereBetween('transaction_date', [$sixMonthsAgo, $endDate])
            ->select(
                DB::raw("DATE_FORMAT(transaction_date, '%Y-%m') as month"),
                'type',
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month', 'type')
            ->orderBy('month', 'asc')
            ->get();
        
        $monthlyTrend = [];
        $months = [];
        
        foreach ($trendData as $item) {
            if (!isset($months[$item->month])) {
                $months[$item->month] = [
                    'month' => $item->month,
                    'month_name' => date('F Y', strtotime($item->month . '-01')),
                    'income' => 0,
                    'expense' => 0,
                    'balance' => 0
                ];
            }
            if ($item->type == 'income') {
                $months[$item->month]['income'] = (int) $item->total;
            } else {
                $months[$item->month]['expense'] = (int) $item->total;
            }
        }
        
        foreach ($months as $month) {
            $month['balance'] = $month['income'] - $month['expense'];
            $monthlyTrend[] = $month;
        }
        
        // Urutkan berdasarkan bulan
        usort($monthlyTrend, function($a, $b) {
            return strcmp($a['month'], $b['month']);
        });
        
        // ========== RESPONSE ==========
        return response()->json([
            'success' => true,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'balance' => $totalIncome - $totalExpense,
            'income_by_category' => $incomeByCategory,
            'expense_by_category' => $expenseByCategory,
            'monthly_trend' => $monthlyTrend
        ]);
    }
}