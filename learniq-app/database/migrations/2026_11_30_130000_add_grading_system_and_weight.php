<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Which scale the class shows grades in (see App\Services\GradingSystem)
        Schema::table('courses', function (Blueprint $table) {
            $table->string('grading_system', 20)->default('percentage');
        });

        // Optional weight (0-100) used for the weighted average. Null = not weighted.
        Schema::table('posts', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('weight');
        });
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('grading_system');
        });
    }
};
