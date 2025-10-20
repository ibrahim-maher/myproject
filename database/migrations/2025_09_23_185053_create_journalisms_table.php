<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('journalisms', function (Blueprint $table) {
            $table->id();
            $table->string('newspaper');
            $table->text('description');
            $table->string('file_path');
            $table->string('file_type');
            $table->date('published_at')->nullable();
            $table->boolean('is_local')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('journalisms');
    }
};
