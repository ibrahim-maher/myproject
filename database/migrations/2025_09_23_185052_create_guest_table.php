<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('guest', function (Blueprint $table) {
            $table->id();
            $table->string('name', 40)->nullable();
            $table->string('email', 50)->nullable();
            $table->string('comment', 500)->nullable();
            $table->string('datetime', 50)->nullable();
            $table->string('country', 30)->nullable();
            $table->integer('view')->default(0);
        });
    }

    public function down()
    {
        Schema::dropIfExists('guest');
    }
};
