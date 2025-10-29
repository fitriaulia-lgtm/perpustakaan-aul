<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tidak ada user default
        // Semua user (admin dan petugas) dibuat melalui form registrasi
        // Ini untuk keamanan dan fleksibilitas
    }
}
