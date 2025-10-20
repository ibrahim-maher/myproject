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
        Schema::table('guest', function (Blueprint $table) {
            $table->boolean('published')->default(0)->after('view');
        });

        // Optionally, publish all existing messages
        // You can comment out this line if you want existing messages to remain unpublished
        DB::table('guest')->update(['published' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guest', function (Blueprint $table) {
            $table->dropColumn('published');
        });
    }
};
