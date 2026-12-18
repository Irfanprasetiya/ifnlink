<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->decimal('harga_normal', 12, 2)->nullable()->after('harga');
            $table->unsignedInteger('durasi_hari')->default(30)->after('harga_normal');
            $table->unsignedInteger('max_cabang')->nullable()->after('max_user');
            $table->json('allowed_menus')->nullable()->after('fitur');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->unsignedInteger('max_cabang')->nullable()->after('max_user');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['harga_normal', 'durasi_hari', 'max_cabang', 'allowed_menus']);
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('max_cabang');
        });
    }
};