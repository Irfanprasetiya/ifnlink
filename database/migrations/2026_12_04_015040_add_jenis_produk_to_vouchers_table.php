<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            if (!Schema::hasColumn('vouchers', 'jenis_produk')) {
                $table->enum('jenis_produk', ['reguler', 'voucher_kosongan', 'voucher_jadi'])
                    ->default('reguler')
                    ->after('kategori_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            if (Schema::hasColumn('vouchers', 'jenis_produk')) {
                $table->dropColumn('jenis_produk');
            }
        });
    }
};