<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database secara idempoten untuk lingkungan lokal maupun cloud produksi.
     */
    public function run(): void
    {
        if (User::query()->count() === 0) {
            $this->call(UserSeeder::class);
        }

        if (Question::query()->count() === 0) {
            $this->call([
                TryoutSampleSeeder::class,
                BatchSoalSkdSeeder::class,
                BatchSoalSkd2Seeder::class,
                BatchSoalSkd3Seeder::class,
                FormatPembahasanSeeder::class,
            ]);
        }
    }
}
