<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Tombol Tambah Transaksi -->
                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('transactions.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            + Catat Transaksi
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($transactions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full border">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border px-4 py-2 text-left">Tanggal</th>
                                        <th class="border px-4 py-2 text-left">Kategori</th>
                                        <th class="border px-4 py-2 text-left">Dompet</th>
                                        <th class="border px-4 py-2 text-left">Deskripsi</th>
                                        <th class="border px-4 py-2 text-right">Jumlah</th>
                                        <th class="border px-4 py-2 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                    <tr>
                                        <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                                        <td class="border px-4 py-2">
                                            <i class="{{ $transaction->category->icon }}"></i>
                                            {{ $transaction->category->name }}
                                        </td>
                                        <td class="border px-4 py-2">{{ $transaction->wallet->name }}</td>
                                        <td class="border px-4 py-2">{{ $transaction->description ?? '-' }}</td>
                                        <td class="border px-4 py-2 text-right font-semibold 
                                            {{ $transaction->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $transaction->type == 'income' ? '+' : '-' }} 
                                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            <a href="{{ route('transactions.edit', $transaction) }}" class="text-blue-600 hover:text-blue-800 mr-2">Edit</a>
                                            <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" 
                                                    onclick="return confirm('Yakin hapus transaksi ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p class="mb-2">Belum ada transaksi.</p>
                            <p>Klik "Catat Transaksi" untuk mulai mencatat pemasukan atau pengeluaran.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>