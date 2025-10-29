<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::latest()->paginate(10);
        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        // Hanya admin yang bisa membuat anggota baru
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menambah data anggota.');
        }
        
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        // Hanya admin yang bisa menyimpan anggota baru
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menambah data anggota.');
        }
        
        $validated = $request->validate([
            'nisn' => ['required','string','max:10','unique:anggota,nisn'],
            'nama' => ['required','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'kelas' => ['nullable','string','max:13'],
            'alamat' => ['nullable','string','max:25'],
            'telepon' => ['nullable','string','max:13'],
        ]);
        Anggota::create($validated);
        return redirect()->route('anggota.index')->with('status','Anggota berhasil ditambahkan');
    }

    public function show(Anggota $anggota)
    {
        return view('anggota.show', compact('anggota'));
    }

    public function edit(Anggota $anggota)
    {
        // Hanya admin yang bisa mengedit anggota
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengedit data anggota.');
        }
        
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        // Hanya admin yang bisa mengupdate anggota
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengupdate data anggota.');
        }
        
        $validated = $request->validate([
            'nisn' => ['required','string','max:10','unique:anggota,nisn,'.$anggota->id],
            'nama' => ['required','string','max:50','regex:/^[a-zA-Z\s]+$/'],
            'kelas' => ['nullable','string','max:13'],
            'alamat' => ['nullable','string','max:25'],
            'telepon' => ['nullable','string','max:13'],
        ]);
        $anggota->update($validated);
        return redirect()->route('anggota.index')->with('status','Anggota berhasil diperbarui');
    }

    public function destroy(Anggota $anggota)
    {
        // Hanya admin yang bisa menghapus anggota
        if (auth()->user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menghapus data anggota.');
        }
        
        $anggota->delete();
        return redirect()->route('anggota.index')->with('status','Anggota berhasil dihapus');
    }
}
