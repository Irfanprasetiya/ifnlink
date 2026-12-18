<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stok_opname_details', function (Blueprint $table) {
            $table->bigInteger('harga_modal')->default(0)->after('selisih');
            $table->bigInteger('nilai_selisih')->default(0)->after('harga_modal'); // Minus = rugi, Plus = lebih
        });
    }

    public function down(): void
    {
        Schema::table('stok_opname_details', function (Blueprint $table) {
            $table->dropColumn(['harga_modal', 'nilai_selisih']);
        });
    }
};
