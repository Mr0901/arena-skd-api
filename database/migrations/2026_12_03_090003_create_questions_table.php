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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tryout_package_id')->nullable()->constrained('tryout_packages')->nullOnDelete();
            $table->enum('category', ['TWK', 'TIU', 'TKP']);
            $table->string('sub_category', 100);
            $table->text('question_text');
            $table->string('image_path')->nullable();
            $table->text('explanation_text')->nullable();
            $table->string('legal_reference')->nullable();
            $table->string('youtube_video_id', 50)->nullable();
            $table->enum('status', ['draft', 'in_review', 'verified', 'published'])->default('draft');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tryout_package_id', 'category', 'status']);
            $table->index('sub_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
