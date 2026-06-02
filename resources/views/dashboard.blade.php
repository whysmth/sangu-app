<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Sangu App') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Selamat datang, {{ Auth::user()->name }}! 👋</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-blue-100 p-4 rounded-lg">
                            <h4 class="font-bold">📊 Total Saldo</h4>
                            <p class="text-2xl font-bold">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-green-100 p-4 rounded-lg">
                            <h4 class="font-bold">💰 Pemasukan Bulan Ini</h4>
                            <p class="text-2xl font-bold text-green-700">+ Rp {{ number_format($incomeThisMonth, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-red-100 p-4 rounded-lg">
                            <h4 class="font-bold">📉 Pengeluaran Bulan Ini</h4>
                            <p class="text-2xl font-bold text-red-700">- Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Saldo per Dompet -->
                    <div class="mb-8">
                        <h4 class="font-bold mb-2">💼 Saldo per Dompet</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @forelse($wallets as $wallet)
                                <div class="bg-gray-100 p-3 rounded">
                                    <strong>{{ $wallet->name }}</strong><br>
                                    <span class="text-sm {{ $wallet->balance > 0 ? 'text-green-600' : ($wallet->balance < 0 ? 'text-red-600' : 'text-gray-600') }}">
                                        Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-gray-500">Belum ada dompet. <a href="{{ route('wallets.create') }}" class="text-blue-600">Buat dompet</a></div>
                            @endforelse
                        </div>
                    </div>

                    <!-- 5 Transaksi Terbaru -->
                    <div class="mb-8">
                        <h4 class="font-bold mb-2">📋 Transaksi Terbaru</h4>
                        @if($recentTransactions->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full border">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border px-4 py-2 text-left">Tanggal</th>
                                            <th class="border px-4 py-2 text-left">Kategori</th>
                                            <th class="border px-4 py-2 text-left">Dompet</th>
                                            <th class="border px-4 py-2 text-left">Deskripsi</th>
                                            <th class="border px-4 py-2 text-right">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentTransactions as $transaction)
                                            <tr>
                                                <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                                                <td class="border px-4 py-2">
                                                    <i class="{{ $transaction->category->icon }}"></i>
                                                    {{ $transaction->category->name }}
                                                </td>
                                                <td class="border px-4 py-2">{{ $transaction->wallet->name }}</td>
                                                <td class="border px-4 py-2">{{ $transaction->description ?? '-' }}</td>
                                                <td class="border px-4 py-2 text-right {{ $transaction->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $transaction->type == 'income' ? '+' : '-' }} 
                                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-500">Belum ada transaksi. <a href="{{ route('transactions.create') }}" class="text-blue-600">Catat transaksi pertama</a></p>
                        @endif
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('transactions.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            + Catat Transaksi
                        </a>
                        <a href="{{ route('reports.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            📊 Lihat Analisa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>