<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Dompet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Tombol Tambah Dompet -->
                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('wallets.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            + Tambah Dompet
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

                    @if($wallets->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full border">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border px-4 py-2 text-left">Nama Dompet</th>
                                        <th class="border px-4 py-2 text-left">Tipe</th>
                                        <th class="border px-4 py-2 text-right">Saldo</th>
                                        <th class="border px-4 py-2 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($wallets as $wallet)
                                    <tr>
                                        <td class="border px-4 py-2">{{ $wallet->name }}</td>
                                        <td class="border px-4 py-2">
                                            @if($wallet->type == 'cash')
                                                💵 Tunai
                                            @elseif($wallet->type == 'bank')
                                                🏦 Bank
                                            @else
                                                📱 E-Wallet
                                            @endif
                                        </td>
                                        <td class="border px-4 py-2 text-right font-semibold 
                                            {{ $wallet->balance > 0 ? 'text-green-600' : ($wallet->balance < 0 ? 'text-red-600' : 'text-gray-600') }}">
                                            Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            <a href="{{ route('wallets.edit', $wallet) }}" class="text-blue-600 hover:text-blue-800 mr-2">Edit</a>
                                            <form action="{{ route('wallets.destroy', $wallet) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" 
                                                    onclick="return confirm('Yakin hapus dompet {{ $wallet->name }}? Pastikan saldo Rp 0 dan tidak ada transaksi.')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p class="mb-2">Belum ada dompet.</p>
                            <p>Klik "Tambah Dompet" untuk mulai mencatat keuangan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>