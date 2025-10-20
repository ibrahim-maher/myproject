<?php

// Migration 5: create_admin_permissions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // manage_users, delete_posts, view_analytics
            $table->string('display_name');
            $table->text('description')->nullable();
            $table->string('group')->default('general'); // users, content, analytics, system
            $table->timestamps();

            // Add indexes for better performance
            $table->index('name');
            $table->index('group');
            $table->index(['group', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_permissions');
    }
};
