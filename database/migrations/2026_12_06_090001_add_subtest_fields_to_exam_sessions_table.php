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
        Schema::table('exam_sessions', function (Blueprint $table) {
            $table->foreignId('package_id')->nullable()->change();
            $table->enum('session_type', ['package', 'subtest'])->default('package')->after('package_id');
            $table->enum('subtest_category', ['TWK', 'TIU', 'TKP'])->nullable()->after('session_type');
            $table->json('question_ids')->nullable()->after('subtest_category');

            $table->index(['user_id', 'session_type', 'subtest_category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exam_sessions', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'session_type', 'subtest_category']);
            $table->dropColumn(['session_type', 'subtest_category', 'question_ids']);
            $table->foreignId('package_id')->nullable(false)->change();
        });
    }
};
