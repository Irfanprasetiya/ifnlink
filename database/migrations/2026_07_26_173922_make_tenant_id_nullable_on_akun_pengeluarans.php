<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('akun_pengeluarans')) {
            Schema::table('akun_pengeluarans', function (Blueprint $table) {
                if (!Schema::hasColumn('akun_pengeluarans', 'tenant_id')) {
                    $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
                } else {
                    $table->unsignedBigInteger('tenant_id')->nullable()->change();
                }
            });
        }
    }


    public function down()
    {
        Schema::table('akun_pengeluarans', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->nullable(false)->change();
        });
    }
};