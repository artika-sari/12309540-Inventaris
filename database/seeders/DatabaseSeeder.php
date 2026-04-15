<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder user tetap
        $this->call(UserSeeder::class);

        // Optional: generate user random (aman, tidak duplicate)
        User::factory(5)->create();
    }
}
