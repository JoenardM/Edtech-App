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
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('section')->nullable();
            $table->string('level')->nullable();
            $table->string('subject')->nullable();
            $table->string('room')->nullable();
            $table->char('code', 7)->unique();          // 7-digit join code
            $table->unsignedTinyInteger('color')->default(1); // 1..4 => .course-1 .. .course-4
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['course_id', 'user_id']);
        });

        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
            $table->unique(['course_id', 'name']);
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind', 16);                  // announcement | assignment | quiz | question | material
            $table->string('title')->nullable();
            $table->text('body')->nullable();            // instructions, or announcement HTML
            $table->date('due_date')->nullable();
            $table->decimal('points', 8, 2)->nullable();
            $table->dateTime('publish_at')->nullable();  // null = posted immediately
            $table->string('visibility', 8)->default('public'); // public | private
            $table->timestamps();
            $table->index(['course_id', 'kind']);
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 8);                   // file | link
            $table->string('name')->nullable();
            $table->string('path')->nullable();          // storage path for files
            $table->string('url', 2048)->nullable();     // for links
            $table->timestamps();
        });

        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('score', 8, 2)->nullable();
            $table->dateTime('turned_in_at')->nullable();
            $table->timestamps();
            $table->unique(['post_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('topics');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('courses');
    }
};
