<?php

// Migration 6: create_admin_permission_admin_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_permission_admin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->foreignId('admin_permission_id')->constrained('admin_permissions')->onDelete('cascade');
            $table->timestamps();

            // Prevent duplicate assignments
            $table->unique(['admin_id', 'admin_permission_id'], 'admin_permission_unique');

            // Add indexes for better performance
            $table->index('admin_id');
            $table->index('admin_permission_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_permission_admin');
    }
};
