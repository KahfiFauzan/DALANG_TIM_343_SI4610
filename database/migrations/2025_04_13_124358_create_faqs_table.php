<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('question')->nullable();
                $table->text('answer')->nullable();
                $table->timestamps();
            });
            return;
        }

        if (!Schema::hasColumn('faqs', 'question')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->string('question')->nullable();
            });
        }
        if (!Schema::hasColumn('faqs', 'answer')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->text('answer')->nullable();
            });
        }
    }

    public function down(): void
    {
        // The original FAQ migration owns the table; do not delete existing FAQ data.
    }
};
