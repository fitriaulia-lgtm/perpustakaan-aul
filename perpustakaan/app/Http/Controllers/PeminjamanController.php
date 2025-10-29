<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon; // Import Carbon

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with('anggota', 'buku');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            if ($request->status === 'aktif') {
                $query->whereIn('status', ['dipinjam', 'terlambat']);
            } elseif ($request->status === 'hari_ini') {
                $query->whereDate('tanggal_pinjam', today());
            } elseif ($request->status === 'bulan_ini') {
                $query->whereYear('tanggal_pinjam', now()->year)
                      ->whereMonth('tanggal_pinjam', now()->month);
            } elseif ($request->status === 'segera') {
                $query->where('status', 'dipinjam')
                      ->where('tanggal_jatuh_tempo', '<=', now()->addDays(3));
            } elseif ($request->status === 'terlambat') {
                $query->whereIn('status', ['dipinjam', 'terlambat'])
                      ->where('tanggal_jatuh_tempo', '<', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        $peminjamans = $query->latest()->paginate(10);
        $anggotas = Anggota::orderBy('nama')->get();
        // Hanya ambil buku yang stoknya > 0 saat ini
        $bukus = Buku::orderBy('judul')->where('stok', '>', 0)->get();

        return view('peminjaman.index', compact('peminjamans', 'anggotas', 'bukus'));
    }

   public function store(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            // Tanggal kembali boleh kosong, tapi jika diisi harus setelah tanggal pinjam
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam', 
        ]);

        // 2. Cek ketersediaan stok buku
        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return redirect()->back()->with('error', 'Stok buku tidak tersedia atau sudah habis.');
        }

        // 3. Buat data peminjaman baru
        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_jatuh_tempo' => \Carbon\Carbon::parse($request->tanggal_pinjam)->addDays(5), // Jatuh tempo 5 hari
            'tanggal_kembali' => $request->tanggal_kembali, // Simpan tanggal kembali dari form (bisa null)
            'status' => 'dipinjam', // Status SELALU 'dipinjam' saat dibuat melalui form ini
        ]);

        // 4. Stok buku SELALU berkurang karena statusnya dipinjam
        $buku->stok -= 1;
        $buku->save();

        // 5. Kembalikan ke halaman sebelumnya dengan pesan sukses
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    // Anda akan membutuhkan method terpisah untuk proses pengembalian
    public function returnBook(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:'.$peminjaman->tanggal_pinjam,
        ]);

        // Hitung denda jika terlambat
        $denda = 0;
        $tanggalKembali = Carbon::parse($request->tanggal_kembali);
        if ($tanggalKembali->greaterThan($peminjaman->tanggal_jatuh_tempo)) {
            $selisihHari = $tanggalKembali->diffInDays($peminjaman->tanggal_jatuh_tempo);
            $dendaPerHari = 1000; // Contoh denda Rp 1.000 per hari
            $denda = $selisihHari * $dendaPerHari;
        }

        // Update status peminjaman
        $peminjaman->update([
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dikembalikan',
            'denda' => $denda,
        ]);

        // Tambahkan stok buku kembali
        $buku = Buku::findOrFail($peminjaman->buku_id);
        $buku->stok += 1;
        $buku->save();

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan.');
    }

    // ... method show, edit, update, destroy jika ada ...
}