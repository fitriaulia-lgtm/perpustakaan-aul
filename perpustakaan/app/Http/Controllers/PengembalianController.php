<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    /**
     * Menampilkan daftar peminjaman yang aktif untuk proses pengembalian.
     */
    public function index()
    {
        $query = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->latest();

        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('buku', function ($subq) use ($search) {
                    $subq->where('judul', 'like', '%' . $search . '%');
                })->orWhereHas('anggota', function ($subq) use ($search) {
                    $subq->where('nama', 'like', '%' . $search . '%');
                });
            });
        }

        $peminjamanAktif = $query->paginate(10)->withQueryString();

        return view('pengembalian.index', compact('peminjamanAktif'));
    }

    /**
     * Memproses pengembalian buku.
     */
    public function update(Request $request, Peminjaman $pengembalian)
    {
        // Update status peminjaman menjadi 'dikembalikan'
        $pengembalian->status = 'dikembalikan';
        $pengembalian->tanggal_kembali = now();
        $pengembalian->save();

        // Tambah stok buku yang bersangkutan
        $pengembalian->buku->stok += 1;
        $pengembalian->buku->save();

        return redirect()->route('pengembalian.index')->with('success', 'Buku berhasil dikembalikan.');
    }
}