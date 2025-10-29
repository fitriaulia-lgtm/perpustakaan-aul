<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $q = request('q');
        $bukus = Buku::with('kategori')
            ->when($q, function($query) use ($q) {
                $query->where('judul','like',"%$q%")
                      ->orWhere('penulis','like',"%$q%");
            })
            ->latest()->paginate(10)->withQueryString();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        // Hanya admin yang bisa membuat buku baru
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menambah data buku.');
        }
        
        $kategoris = Kategori::orderBy('nama')->get();
        return view('buku.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        // Hanya admin yang bisa menyimpan buku baru
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menambah data buku.');
        }
        
        $validated = $request->validate([
            'kategori_id' => ['required','exists:kategoris,id'],
            'judul' => ['required','string','max:25','regex:/^[a-zA-Z\s]+$/'],
            'penulis' => ['required','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'penerbit' => ['nullable','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'kota_penerbit' => ['nullable','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'tahun_terbit' => ['nullable','string','max:4','regex:/^\d{4}$/'],
            'isbn' => ['nullable','string','max:13','unique:buku,isbn'],
            'stok' => ['required','integer','min:0'],
        ]);
        Buku::create($validated);
        return redirect()->route('buku.index')->with('status', 'Buku berhasil ditambahkan');
    }

    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        // Hanya admin yang bisa mengedit buku
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengedit data buku.');
        }
        
        $kategoris = Kategori::orderBy('nama')->get();
        return view('buku.edit', compact('buku','kategoris'));
    }

    public function update(Request $request, Buku $buku)
    {
        // Hanya admin yang bisa mengupdate buku
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengupdate data buku.');
        }
        
        $validated = $request->validate([
            'kategori_id' => ['required','exists:kategoris,id'],
            'judul' => ['required','string','max:25','regex:/^[a-zA-Z\s]+$/'],
            'penulis' => ['required','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'penerbit' => ['nullable','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'kota_penerbit' => ['nullable','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'tahun_terbit' => ['nullable','string','max:4','regex:/^\d{4}$/'],
            'isbn' => ['nullable','string','max:13','unique:buku,isbn,'.$buku->id],
            'stok' => ['required','integer','min:0'],
        ]);
        $buku->update($validated);
        return redirect()->route('buku.index')->with('status', 'Buku berhasil diperbarui');
    }

    public function destroy(Buku $buku)
    {
        // Hanya admin yang bisa menghapus buku
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menghapus data buku.');
        }
        
        $buku->delete();
        return redirect()->route('buku.index')->with('status', 'Buku berhasil dihapus');
    }
}
