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
        Schema::table('attachments', function (Blueprint $table) {
            // Add YouTube support columns
            $table->string('youtube_url')->nullable()->after('file_size');
            $table->string('youtube_id', 20)->nullable()->after('youtube_url');

            // Add name and path columns for frontend compatibility
            $table->string('name')->nullable()->after('title');
            $table->string('path')->nullable()->after('file_path');

            // Add index for better performance
            $table->index(['type', 'created_at']);
            $table->index('youtube_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attachments', function (Blueprint $table) {
            $table->dropIndex(['type', 'created_at']);
            $table->dropIndex(['youtube_id']);

            $table->dropColumn([
                'youtube_url',
                'youtube_id',
                'name',
                'path'
            ]);
        });
    }
};
