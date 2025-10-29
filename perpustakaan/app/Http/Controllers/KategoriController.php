<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        // Hitung jumlah judul dan total stok per kategori
        $kategoris = Kategori::withCount('bukus')
            ->withSum('bukus', 'stok')
            ->orderBy('nama')
            ->paginate(10);
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        // Hanya admin yang bisa membuat kategori baru
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menambah data kategori.');
        }
        
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        // Hanya admin yang bisa menyimpan kategori baru
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menambah data kategori.');
        }
        
        $validated = $request->validate([
            'nama' => ['required','max:25','regex:/^[a-zA-Z\s]+$/','unique:kategoris,nama'],
            'deskripsi' => ['nullable','string','max:100','regex:/^[a-zA-Z\s]+$/']
        ]);
        Kategori::create($validated);
        return redirect()->route('kategori.index')->with('status','Kategori berhasil ditambahkan');
    }

    public function show(Kategori $kategori)
    {
        return view('kategori.show', compact('kategori'));
    }

    public function edit(Kategori $kategori)
    {
        // Hanya admin yang bisa mengedit kategori
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengedit data kategori.');
        }
        
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        // Hanya admin yang bisa mengupdate kategori
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengupdate data kategori.');
        }
        
        $validated = $request->validate([
            'nama' => ['required','max:25','regex:/^[a-zA-Z\s]+$/','unique:kategoris,nama,'.$kategori->id],
            'deskripsi' => ['nullable','string','max:100','regex:/^[a-zA-Z\s]+$/']
        ]);
        $kategori->update($validated);
        return redirect()->route('kategori.index')->with('status','Kategori berhasil diperbarui');
    }

    public function destroy(Kategori $kategori)
    {
        // Hanya admin yang bisa menghapus kategori
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menghapus data kategori.');
        }
        
        $kategori->delete();
        return redirect()->route('kategori.index')->with('status','Kategori berhasil dihapus');
    }
}
