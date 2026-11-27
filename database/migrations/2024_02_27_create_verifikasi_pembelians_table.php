<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_pembelians', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('jenis');
            $table->string('address');
            $table->decimal('jumlah', 10, 2);
            $table->string('status');
            $table->string('bukti_pembayaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_pembelians');
    }
};