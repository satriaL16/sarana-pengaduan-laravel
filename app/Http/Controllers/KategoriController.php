<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Menampilkan semua kategori.
    public function index()
    {
        $kategoris = Kategori::orderBy('ket_kategori', 'asc')->get();

        return view('admin.kategori.index', compact('kategoris'));
    }

     // Menampilkan form tambah kategori.
    public function create()
    {
        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ket_kategori' => 'required|string|max:30|unique:kategoris,ket_kategori',
        ], [
            'ket_kategori.required' => 'Kategori wajib diisi.',
            'ket_kategori.unique' => 'Kategori sudah ada.',
            'ket_kategori.max' => 'Kategori maksimal 30 karakter.',
        ]);

        Kategori::create($validated);

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori.
    public function edit($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return redirect('/admin/kategori')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin.kategori.edit', compact('kategori'));
    }

    // Mengubah data kategori.
    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return redirect('/admin/kategori')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $validated = $request->validate([
            'ket_kategori' => 'required|string|max:30|unique:kategoris,ket_kategori,' . $kategori->id,
        ], [
            'ket_kategori.required' => 'Kategori wajib diisi.',
            'ket_kategori.unique' => 'Kategori sudah digunakan.',
            'ket_kategori.max' => 'Kategori maksimal 30 karakter.',
        ]);

        $kategori->update($validated);

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil diubah.');
    }

    // Menghapus kategori.
    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return redirect('/admin/kategori')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $kategori->delete();

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}