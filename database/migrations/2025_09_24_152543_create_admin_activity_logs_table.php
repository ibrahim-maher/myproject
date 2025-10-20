<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->string('action'); // login, logout, create_user, delete_post, etc.
            $table->string('model_type')->nullable(); // App\Models\Post, App\Models\User
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description')->nullable();
            $table->json('properties')->nullable(); // Store additional data
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            // Add indexes for better performance and queries
            $table->index('admin_id');
            $table->index('action');
            $table->index(['model_type', 'model_id']);
            $table->index('created_at');
            $table->index(['admin_id', 'created_at']);
            $table->index(['admin_id', 'action']);
            $table->index('ip_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_activity_logs');
    }
};
