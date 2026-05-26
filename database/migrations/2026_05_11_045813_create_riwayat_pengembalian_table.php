<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('riwayat_pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
            $table->date('tanggal_kembali');
            $table->string('denda')->default('Rp 0');
            $table->enum('status', ['Selesai', 'Terlambat'])->default('Selesai');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('riwayat_pengembalian');
    }
};