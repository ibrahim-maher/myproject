<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('albums', function (Blueprint $table) {
            if (!Schema::hasColumn('albums', 'artist')) {
                $table->string('artist')->nullable();
            }
            if (!Schema::hasColumn('albums', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }
        });
    }

    public function down()
    {
        Schema::table('albums', function (Blueprint $table) {
            if (Schema::hasColumn('albums', 'artist')) {
                $table->dropColumn('artist');
            }
            if (Schema::hasColumn('albums', 'is_featured')) {
                $table->dropColumn('is_featured');
            }
        });
    }
};
