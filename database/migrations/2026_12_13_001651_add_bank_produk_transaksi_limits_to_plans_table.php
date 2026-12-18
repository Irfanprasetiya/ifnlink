<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->unsignedInteger('max_bank')->nullable()->after('max_cabang');
            $table->unsignedInteger('max_produk')->nullable()->after('max_bank');
            $table->unsignedInteger('max_transaksi_harian')->nullable()->after('max_produk');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['max_bank', 'max_produk', 'max_transaksi_harian']);
        });
    }
};