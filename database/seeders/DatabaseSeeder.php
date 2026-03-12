<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin HarvestHero',
            'email' => 'admin@harvesthero.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create donator users
        User::factory()->create([
            'name' => 'Hotel Santika Jakarta',
            'email' => 'x',
            'password' => bcrypt('password'),
            'role' => 'donator',
        ]);

        User::factory()->create([
            'name' => 'Restoran Sederhana',
            'email' => 'sederhana@resto.com',
            'password' => bcrypt('password'),
            'role' => 'donator',
        ]);

        User::factory()->create([
            'name' => 'Grand Ballroom Hotel Mulia',
            'email' => 'mulia@hotel.com',
            'password' => bcrypt('password'),
            'role' => 'donator',
        ]);

        User::factory()->create([
            'name' => 'Bakery House Kemang',
            'email' => 'bakery@kemang.com',
            'password' => bcrypt('password'),
            'role' => 'donator',
        ]);

        // Seed food donations
        $this->call([
            FoodDonationSeeder::class,
        ]);
    }
}
