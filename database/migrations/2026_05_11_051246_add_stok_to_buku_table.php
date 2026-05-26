<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('buku', function (Blueprint $table) {
            if (!Schema::hasColumn('buku', 'stok')) {
                $table->integer('stok')->default(0)->after('tahun');
            }
        });
    }

    public function down(): void {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('stok');
        });
    }
};