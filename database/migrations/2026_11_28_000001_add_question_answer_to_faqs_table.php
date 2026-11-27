<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Support databases where the older FAQ migrations were already recorded.
        if (Schema::hasTable('faqs') && !Schema::hasColumn('faqs', 'question')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->string('question')->nullable();
            });
        }
        if (Schema::hasTable('faqs') && !Schema::hasColumn('faqs', 'answer')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->text('answer')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Avoid dropping fields owned by older migrations.
    }
};
