<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transfer Antar Dompet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Informasi -->
                    <div class="mb-6 p-3 bg-blue-50 rounded-lg text-sm text-blue-800">
                        <strong>💡 Informasi:</strong> Fitur ini digunakan untuk mencatat perpindahan uang antar dompet, 
                        seperti tarik tunai (Bank → Tunai), topup e-wallet (Bank → OVO), atau transfer antar rekening.
                    </div>

                    <form method="POST" action="{{ route('transfers.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="from_wallet_id" class="block text-sm font-medium text-gray-700">Dompet Asal (Pengirim)</label>
                            <select name="from_wallet_id" id="from_wallet_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Pilih Dompet Asal</option>
                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}" {{ old('from_wallet_id') == $wallet->id ? 'selected' : '' }}>
                                        {{ $wallet->name }} (Saldo: Rp {{ number_format($wallet->balance, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('from_wallet_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="to_wallet_id" class="block text-sm font-medium text-gray-700">Dompet Tujuan (Penerima)</label>
                            <select name="to_wallet_id" id="to_wallet_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Pilih Dompet Tujuan</option>
                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}" {{ old('to_wallet_id') == $wallet->id ? 'selected' : '' }}>
                                        {{ $wallet->name }} (Saldo: Rp {{ number_format($wallet->balance, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('to_wallet_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="amount" class="block text-sm font-medium text-gray-700">Jumlah Transfer (Rp)</label>
                            <input type="number" name="amount" id="amount" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Contoh: 500000" min="1" value="{{ old('amount') }}">
                            @error('amount')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="transfer_date" class="block text-sm font-medium text-gray-700">Tanggal Transfer</label>
                            <input type="date" name="transfer_date" id="transfer_date" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('transfer_date', date('Y-m-d')) }}">
                            @error('transfer_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Catatan (Opsional)</label>
                            <textarea name="description" id="description" rows="2"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Contoh: Tarik tunai BCA, Topup OVO, dll">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('transactions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                Transfer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>