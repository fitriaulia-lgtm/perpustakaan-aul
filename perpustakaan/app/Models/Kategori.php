<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     *
     * @var string
     */
    protected $table = 'kategoris'; // <-- TAMBAHKAN BARIS INI

    /**
     * Atribut yang bisa diisi secara massal.
     *
     * @var array
     */
    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    /**
     * Relasi ke Buku (satu kategori memiliki banyak buku).
     */
    public function bukus()
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }
}