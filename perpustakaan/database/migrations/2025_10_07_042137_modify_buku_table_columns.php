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
        Schema::table('buku', function (Blueprint $table) {
            $table->string('judul', 25)->change();
            $table->string('penulis', 50)->change();
            $table->string('penerbit', 50)->nullable()->change();
            $table->string('kota_penerbit', 50)->nullable()->change();
            $table->string('tahun_terbit', 4)->nullable()->change();
            $table->string('isbn', 13)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('judul')->change();
            $table->string('penulis')->change();
            $table->string('penerbit')->nullable()->change();
            $table->string('kota_penerbit')->nullable()->change();
            $table->integer('tahun_terbit')->nullable()->change();
            $table->string('isbn')->nullable()->change();
        });
    }
};
