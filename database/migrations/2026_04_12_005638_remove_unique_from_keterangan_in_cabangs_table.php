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
        if (Schema::hasIndex('cabangs', 'cabangs_keterangan_unique')) {
            Schema::table('cabangs', function (Blueprint $table) {
                $table->dropUnique('cabangs_keterangan_unique');
            });
        }
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cabangs', function (Blueprint $table) {
            //
        });
    }
};
