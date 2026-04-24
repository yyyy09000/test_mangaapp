<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapter_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete()->index();
            $table->timestamps();

            $table->unique(['user_id', 'chapter_id']);
            $table->index(['chapter_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapter_likes');
    }
};

