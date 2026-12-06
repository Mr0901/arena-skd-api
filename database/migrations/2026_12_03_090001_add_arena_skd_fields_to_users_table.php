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
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->enum('role', ['admin', 'user'])->default('user')->after('password');
            $table->enum('formasi_target', ['umum', 'cumlaude', 'disabilitas'])->default('umum')->after('role');
            $table->unsignedInteger('xp_points')->default(0)->after('formasi_target');
            $table->unsignedInteger('current_streak')->default(0)->after('xp_points');
            $table->date('last_activity_date')->nullable()->after('current_streak');
            $table->enum('league_tier', ['perunggu', 'perak', 'emas', 'berlian', 'garuda'])->default('perunggu')->after('last_activity_date');
            $table->boolean('is_premium')->default(false)->after('league_tier');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'google_id',
                'role',
                'formasi_target',
                'xp_points',
                'current_streak',
                'last_activity_date',
                'league_tier',
                'is_premium',
            ]);
            $table->string('password')->nullable(false)->change();
        });
    }
};
