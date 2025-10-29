<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import BelongsTo
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     */
    protected $table = 'buku';

    /**
     * Atribut yang bisa diisi secara massal.
     */
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'kota_penerbit',
        'tahun_terbit',
        'stok',
        'kategori_id',
        'isbn', // Tambahkan ISBN jika ada di migrasi Anda
    ];

    /**
     * Mendefinisikan relasi "belongsTo" ke model Kategori.
     * Sebuah buku hanya memiliki satu kategori.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Mendefinisikan relasi "hasMany" ke model Peminjaman.
     * Sebuah buku bisa memiliki banyak catatan peminjaman.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}