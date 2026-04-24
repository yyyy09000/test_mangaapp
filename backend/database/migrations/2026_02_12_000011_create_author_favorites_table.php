<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('author_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->index();
            $table->string('author_key')->index();
            $table->string('author_name');
            $table->string('author_account')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'author_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('author_favorites');
    }
};

