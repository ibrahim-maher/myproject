<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained('albums')->onDelete('cascade');
            $table->string('title');
            $table->text('lyrics')->nullable();
            $table->string('audio_file')->nullable();
            $table->string('download_file')->nullable();
            $table->enum('collection_type', ['national', 'folk', 'emotional'])->default('national');

            $table->integer('duration')->nullable(); // in seconds
            $table->integer('track_number')->default(1);
            $table->integer('type')->default(1); // 1=national, 2=folk, 3=emotional
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('songs');
    }
};
