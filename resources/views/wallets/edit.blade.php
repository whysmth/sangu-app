<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Dompet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('wallets.update', $wallet) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Dompet</label>
                            <input type="text" name="name" id="name" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ old('name', $wallet->name) }}">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="type" class="block text-sm font-medium text-gray-700">Tipe Dompet</label>
                            <select name="type" id="type" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="cash" {{ $wallet->type == 'cash' ? 'selected' : '' }}>💵 Tunai</option>
                                <option value="bank" {{ $wallet->type == 'bank' ? 'selected' : '' }}>🏦 Bank</option>
                                <option value="ewallet" {{ $wallet->type == 'ewallet' ? 'selected' : '' }}>📱 E-Wallet</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Saldo Saat Ini</label>
                            <div class="mt-1 p-3 bg-gray-100 rounded-lg font-semibold 
                                {{ $wallet->balance > 0 ? 'text-green-600' : ($wallet->balance < 0 ? 'text-red-600' : 'text-gray-600') }}">
                                Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                            </div>
                            <small class="text-gray-500">Saldo tidak bisa diedit langsung. Gunakan fitur transaksi untuk menambah/mengurangi saldo.</small>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('wallets.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>