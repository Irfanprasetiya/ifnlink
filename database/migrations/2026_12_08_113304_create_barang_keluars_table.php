<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('barang_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('kode_keluar', 30)->index();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('produk_konter_id')->index();
            $table->string('kategori', 30); // rusak, hilang, retur, operasional, kadaluarsa
            $table->integer('qty');
            $table->date('tanggal');
            $table->string('keterangan')->nullable();
            $table->unsignedBigInteger('user_id')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluars');
    }
};