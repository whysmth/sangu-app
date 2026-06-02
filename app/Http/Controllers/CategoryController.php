<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        // Ambil kategori bawaan (is_default = true) + kategori buatan user sendiri
        $categories = Category::where('user_id', Auth::id())
            ->orWhere('is_default', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'icon' => 'nullable|string|max:50',
        ]);

        Category::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'type' => $request->type,
            'icon' => $request->icon ?? 'fa-tag',
            'is_default' => false,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Category $category)
    {
        // Kategori bawaan tidak bisa diedit
        if ($category->is_default || $category->user_id !== Auth::id()) {
            abort(403);
        }
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        if ($category->is_default || $category->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:50',
        ]);

        $category->update($request->only('name', 'icon'));

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Category $category)
    {
        // Kategori bawaan tidak bisa dihapus
        if ($category->is_default || $category->user_id !== Auth::id()) {
            abort(403);
        }

        // Cek apakah kategori sudah dipakai di transaksi
        if ($category->transactions()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus kategori yang sudah memiliki transaksi!');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}