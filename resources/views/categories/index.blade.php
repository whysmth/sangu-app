<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Tombol Tambah Kategori -->
                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('categories.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            + Tambah Kategori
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

                    <!-- Kategori Pemasukan -->
                    <h4 class="font-bold text-lg mb-2 text-green-600">📈 Pemasukan</h4>
                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-2 text-left">Nama Kategori</th>
                                    <th class="border px-4 py-2 text-left">Icon</th>
                                    <th class="border px-4 py-2 text-center">Status</th>
                                    <th class="border px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $incomeCategories = $categories->where('type', 'income');
                                @endphp
                                @forelse($incomeCategories as $category)
                                    <tr>
                                        <td class="border px-4 py-2">{{ $category->name }}</td>
                                        <td class="border px-4 py-2">
                                            <i class="{{ $category->icon }}"></i>
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            @if($category->is_default)
                                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Bawaan</span>
                                            @else
                                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">Kustom</span>
                                            @endif
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            @if(!$category->is_default)
                                                <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800 mr-2">Edit</a>
                                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</button>
                                                </form>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="border px-4 py-2 text-center text-gray-500">Belum ada kategori pemasukan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Kategori Pengeluaran -->
                    <h4 class="font-bold text-lg mb-2 text-red-600">📉 Pengeluaran</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-2 text-left">Nama Kategori</th>
                                    <th class="border px-4 py-2 text-left">Icon</th>
                                    <th class="border px-4 py-2 text-center">Status</th>
                                    <th class="border px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $expenseCategories = $categories->where('type', 'expense');
                                @endphp
                                @forelse($expenseCategories as $category)
                                    <tr>
                                        <td class="border px-4 py-2">{{ $category->name }}</td>
                                        <td class="border px-4 py-2">
                                            <i class="{{ $category->icon }}"></i>
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            @if($category->is_default)
                                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Bawaan</span>
                                            @else
                                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">Kustom</span>
                                            @endif
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            @if(!$category->is_default)
                                                <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800 mr-2">Edit</a>
                                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</button>
                                                </form>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="border px-4 py-2 text-center text-gray-500">Belum ada kategori pengeluaran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>