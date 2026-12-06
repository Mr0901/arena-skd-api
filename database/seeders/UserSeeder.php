<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Seed akun Admin dan Peserta uji coba Arena SKD tanpa kredensial hardcoded.
     */
    public function run(): void
    {
        $adminPassword = env('ADMIN_DEFAULT_PASSWORD');
        $demoUserPassword = env('DEMO_USER_PASSWORD');

        $resolvedAdminPassword = is_string($adminPassword) && $adminPassword !== ''
            ? $adminPassword
            : Str::password(20);

        $resolvedDemoPassword = is_string($demoUserPassword) && $demoUserPassword !== ''
            ? $demoUserPassword
            : Str::password(20);

        User::updateOrCreate(
            ['email' => 'admin@arenaskd.id'],
            [
                'name' => 'Admin Arena SKD',
                'password' => Hash::make($resolvedAdminPassword),
                'role' => 'admin',
                'formasi_target' => 'umum',
                'xp_points' => 0,
                'current_streak' => 0,
                'league_tier' => 'garuda',
                'is_premium' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'peserta@arenaskd.id'],
            [
                'name' => 'Peserta Uji Coba',
                'password' => Hash::make($resolvedDemoPassword),
                'role' => 'user',
                'formasi_target' => 'umum',
                'xp_points' => 150,
                'current_streak' => 3,
                'last_activity_date' => now()->toDateString(),
                'league_tier' => 'perunggu',
                'is_premium' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
