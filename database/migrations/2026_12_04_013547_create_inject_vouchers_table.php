<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inject_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('kode_inject')->unique();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('cabang_id')->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('bank_id'); // Akun server pulsa (Digipos, Sidompul, dll)
            $table->unsignedBigInteger('voucher_kosongan_id')->nullable(); // Null jika inject langsung tanpa fisik
            $table->unsignedBigInteger('voucher_jadi_id')->nullable(); // Produk paket data tujuan
            $table->enum('metode_output', ['simpan_stok', 'langsung_lunas', 'masuk_keranjang', 'tanpa_voucher']);
            $table->integer('qty');
            $table->decimal('hpp_kosongan', 15, 2)->default(0);
            $table->decimal('modal_server_satuan', 15, 2);
            $table->decimal('total_modal_server', 15, 2);
            $table->decimal('hpp_jadi_satuan', 15, 2);
            $table->decimal('harga_jual_satuan', 15, 2)->default(0);
            $table->unsignedBigInteger('penjualan_id')->nullable(); // Terisi jika metode langsung_lunas
            $table->string('nomor_tujuan')->nullable(); // Opsional jika inject langsung ke nomor HP
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inject_vouchers');
    }
};