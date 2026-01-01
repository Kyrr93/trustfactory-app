<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Create admin user for notifications
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@trustfactory.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        $this->call([
            ProductSeeder::class,
        ]);
    }
}
