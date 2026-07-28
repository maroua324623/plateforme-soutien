<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homeworks', function (Blueprint $table) {
            $table->foreignId('level_id')->nullable()->after('professor_id')->constrained()->nullOnDelete();
            $table->foreignId('stream_id')->nullable()->after('level_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('homeworks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('level_id');
            $table->dropConstrainedForeignId('stream_id');
        });
    }
};
