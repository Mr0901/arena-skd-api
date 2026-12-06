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
        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('tryout_packages')->cascadeOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('expires_at');
            $table->timestamp('finished_at')->nullable();
            $table->unsignedSmallInteger('score_twk')->default(0);
            $table->unsignedSmallInteger('score_tiu')->default(0);
            $table->unsignedSmallInteger('score_tkp')->default(0);
            $table->unsignedSmallInteger('total_score')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'package_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_sessions');
    }
};
