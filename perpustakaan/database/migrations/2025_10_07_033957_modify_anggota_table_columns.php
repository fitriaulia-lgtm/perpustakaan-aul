<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->string('nama', 50)->change();
            $table->string('nisn', 10)->change();
            $table->string('alamat', 25)->nullable()->change();
            $table->string('telepon', 13)->nullable()->change();
            $table->string('kelas', 13)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->string('nama')->change();
            $table->string('nisn')->change();
            $table->string('alamat')->nullable()->change();
            $table->string('telepon')->nullable()->change();
            $table->string('kelas')->nullable()->change();
        });
    }
};
