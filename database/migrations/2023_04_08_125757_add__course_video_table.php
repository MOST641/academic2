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
        Schema::create('course_video', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('path');
            $table->string('description')->nullable();
            $table->foreignId('course_id');
            $table->foreign('course_id')->references('id')->on('courses')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_video');
    }
};
