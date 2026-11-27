<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exchanges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('status')->default('Pending');
            $table->string('phone');
            $table->date('date');
            $table->time('time');
            $table->string('district');
            $table->string('subdistrict');
            $table->text('address');
            $table->text('additional_notes')->nullable();
            $table->string('photo');
            $table->json('details')->nullable(); // Tambahan kolom JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchanges');
    }
};

