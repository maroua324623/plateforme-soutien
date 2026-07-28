<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('level_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $table->foreignId('stream_id')->nullable()->after('level_id')->constrained()->nullOnDelete();
            $table->string('school_year')->nullable()->after('stream_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('level_id');
            $table->dropConstrainedForeignId('stream_id');
            $table->dropColumn('school_year');
        });
    }
};
