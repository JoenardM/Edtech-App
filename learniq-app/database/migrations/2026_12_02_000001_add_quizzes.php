<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Questions of a quiz built inside LearnIQ
        if (!Schema::hasTable('quiz_questions')) {
            Schema::create('quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('post_id')->constrained()->cascadeOnDelete();
                $table->unsignedSmallInteger('position')->default(0);
                $table->string('type', 8);                 // mc | tf | short
                $table->text('question');
                $table->text('options')->nullable();       // JSON list (multiple choice)
                $table->text('answer')->nullable();        // JSON: option index | true/false | accepted answers
                $table->timestamps();
                $table->index(['post_id', 'position']);
            });
        }

        // Student answers, plus the turn-in columns the app code already uses
        Schema::table('submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('submissions', 'file_path')) {
                $table->string('file_path')->nullable();
            }
            if (!Schema::hasColumn('submissions', 'file_name')) {
                $table->string('file_name')->nullable();
            }
            if (!Schema::hasColumn('submissions', 'link')) {
                $table->string('link', 500)->nullable();
            }
            if (!Schema::hasColumn('submissions', 'answers')) {
                $table->text('answers')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
        Schema::table('submissions', function (Blueprint $table) {
            if (Schema::hasColumn('submissions', 'answers')) {
                $table->dropColumn('answers');
            }
        });
    }
};
