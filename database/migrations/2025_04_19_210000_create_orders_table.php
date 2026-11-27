<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('catalog_id')->constrained()->onDelete('cascade');
            $table->string('transaction_id')->nullable();
            $table->string('invoice_number')->unique(); // better to make invoice_number unique
            $table->string('snap_token')->nullable();
            $table->unsignedInteger('quantity');
            $table->decimal('total_price', 15, 2);
            $table->text('address')->nullable();
            $table->string('shipping_location')->nullable(); // <-- Tambahan kolom baru
            $table->string('status')->default('pending');
            $table->enum('shipping_status', ['dikemas', 'dikirim', 'selesai'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
}
