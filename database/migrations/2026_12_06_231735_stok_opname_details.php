<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stok_opnames', function (Blueprint $table) {
            if (!Schema::hasColumn('stok_opnames', 'status')) {
                $table->enum('status', ['draft', 'approved'])->default('draft')->after('catatan');
            }
            if (!Schema::hasColumn('stok_opnames', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('stok_opnames', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
        });

        // Tandai data opname lama (sebelum pembaruan alur) sebagai approved
        DB::table('stok_opnames')->whereNull('approved_at')->update([
            'status' => 'approved',
        ]);

        if (!Schema::hasTable('stok_opname_details')) {
            Schema::create('stok_opname_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('stok_opname_id')->constrained('stok_opnames')->cascadeOnDelete();
                $table->foreignId('voucher_id')->constrained('vouchers')->cascadeOnDelete();
                $table->integer('stok_sistem')->default(0);
                $table->integer('stok_aktual')->nullable(); // null = belum dihitung petugas
                $table->integer('selisih')->default(0);
                $table->string('keterangan')->nullable();
                $table->timestamps();

                $table->unique(['stok_opname_id', 'voucher_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_opname_details');

        Schema::table('stok_opnames', function (Blueprint $table) {
            if (Schema::hasColumn('stok_opnames', 'approved_by')) {
                $table->dropConstrainedForeignId('approved_by');
            }
            $columns = array_filter(['status', 'approved_at'], fn($col) => Schema::hasColumn('stok_opnames', $col));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};