<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    /**
     * Menampilkan riwayat peminjaman yang sudah selesai.
     */
    public function index()
    {
        $query = Peminjaman::where('status', 'dikembalikan')->latest();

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

        $riwayatPeminjaman = $query->paginate(10)->withQueryString();

        return view('riwayat.index', compact('riwayatPeminjaman'));
    }
}