<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manga_submissions', function (Blueprint $table) {
            $table->json('tags')->nullable()->after('genres');
        });
    }

    public function down(): void
    {
        Schema::table('manga_submissions', function (Blueprint $table) {
            $table->dropColumn('tags');
        });
    }
};

