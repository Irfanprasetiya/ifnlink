<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mutasi_stoks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mutasi', 30)->index();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('voucher_id');
            $table->unsignedBigInteger('cabang_asal_id');
            $table->unsignedBigInteger('cabang_tujuan_id');
            $table->integer('qty');
            $table->date('tanggal');
            $table->string('keterangan')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('voucher_id')->references('id')->on('vouchers')->cascadeOnDelete();
            $table->foreign('cabang_asal_id')->references('id')->on('cabangs')->cascadeOnDelete();
            $table->foreign('cabang_tujuan_id')->references('id')->on('cabangs')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_stoks');
    }
};