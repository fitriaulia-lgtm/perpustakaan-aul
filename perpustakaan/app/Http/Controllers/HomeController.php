<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Anggota; // Pastikan semua model yang dibutuhkan sudah di-import

class HomeController extends Controller
{
    /**
     * Menampilkan halaman dashboard dengan data statistik.
     */
    public function index()
    {
        // Mengambil data untuk kartu statistik
        $stats = [
            'total_dipinjam' => Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count(),
            'jatuh_tempo_segera' => Peminjaman::where('status', 'dipinjam')
                                           ->where('tanggal_jatuh_tempo', '<=', now()->addDays(3))
                                           ->count(),
            'terlambat' => Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->where('tanggal_jatuh_tempo', '<', now())->count(),
            'peminjaman_hari_ini' => Peminjaman::whereDate('tanggal_pinjam', today())->count(),
            'peminjaman_bulan_ini' => Peminjaman::whereYear('tanggal_pinjam', now()->year)
                                               ->whereMonth('tanggal_pinjam', now()->month)
                                               ->count(),
        ];

        // Mengambil data buku yang sedang dipinjam (untuk ditampilkan di daftar)
        $bukuDipinjam = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])
            ->with('buku', 'anggota') // Eager load relasi buku dan anggota
            ->latest()
            ->limit(5) // Batasi 5 peminjaman terbaru untuk ditampilkan
            ->get();
            
        // Mengambil data buku terpopuler
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->limit(6) // Batasi 6 buku terpopuler
            ->get();

        // Mengirim semua data yang dibutuhkan ke view
        return view('dashboard', [
            'stats' => $stats,
            'bukuDipinjam' => $bukuDipinjam,
            'bukuPopuler' => $bukuPopuler,
        ]);
    }
}