<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\ServiceSeeder; // Add this line

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Since ServiceSeeder is in this same folder, we call it directly without a 'use' statement at the top
        $this->call([ServiceSeeder::class,
                    TeamMemberSeeder::class,]);
    }
}
