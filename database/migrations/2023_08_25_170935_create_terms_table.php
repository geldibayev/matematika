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
        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->string('term_qq')->unique();
            $table->string('term_ru')->unique();
            $table->string('term_en')->unique();
            $table->mediumText('katex');
            $table->unsignedInteger('views')->default(0);
            $table->foreignId('category_id')->constrained('term_categories');
            $table->foreignId('user_id')->constrained();
            $table->tinyInteger('book_id')->default(1)->comment('First book = 1, Second book = 2');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
