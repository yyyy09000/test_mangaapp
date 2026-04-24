<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manga_comments', function (Blueprint $table) {
            $table->foreignId('chapter_id')->nullable()->after('manga_id')->constrained()->nullOnDelete()->index();
            $table->index(['chapter_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('manga_comments', function (Blueprint $table) {
            $table->dropIndex(['chapter_id', 'created_at']);
            $table->dropConstrainedForeignId('chapter_id');
        });
    }
};

