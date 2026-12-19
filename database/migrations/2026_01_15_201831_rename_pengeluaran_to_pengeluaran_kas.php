<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('pengeluaran') && !Schema::hasTable('pengeluaran_kas')) {
            Schema::rename('pengeluaran', 'pengeluaran_kas');
        }
    }


    public function down()
    {
        Schema::rename('pengeluaran_kas', 'pengeluaran');
    }
};

