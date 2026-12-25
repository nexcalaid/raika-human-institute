<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['permanen', 'bulanan']);
            $table->enum('category', ['kesadaran', 'afirmasi', 'relasi']);
            $table->text('description');
            $table->unsignedBigInteger('price');
            $table->string('thumbnail')->nullable();
            $table->string('instructor_name');
            $table->string('instructor_title')->nullable();
            $table->text('instructor_bio')->nullable();
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
