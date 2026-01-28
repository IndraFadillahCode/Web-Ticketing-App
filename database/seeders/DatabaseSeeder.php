<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            LokasiSeeder::class, // Moved UP: Must create locations before events
            EventSeeder::class,
            TicketSeeder::class,
            OrderSeeder::class,
        ]);
    }
}