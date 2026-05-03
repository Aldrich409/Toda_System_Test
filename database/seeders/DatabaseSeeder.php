<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Toda;
use App\Models\Tricycle;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a dummy Admin user (so you don't get locked out if you migrate:fresh later)
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );

        // 2. Create the main TODA
        $toda = Toda::firstOrCreate(
            ['name' => 'Angono Market TODA'],
            [
                'president_name' => fake()->name(),
                'contact_number' => fake()->phoneNumber(),
                'terminal_location' => 'Angono Public Market',
            ]
        );

        // 3. Generate 30 Randomized Drivers and Tricycles
        for ($i = 0; $i < 70; $i++) {
            
            // Create the Driver
            $driver = Driver::create([
                'toda_id' => $toda->id,
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'license_number' => 'LTO-' . fake()->unique()->numerify('###-###-###'),
                'contact_number' => fake()->phoneNumber(),
                // Weighted status so most are active, but a few are suspended/revoked for the chart
                'status' => fake()->randomElement(['active', 'active', 'active', 'active', 'suspended', 'revoked']),
            ]);

            // Assign a Tricycle to that Driver
            Tricycle::create([
                'driver_id' => $driver->id,
                'body_number' => 'ANG-' . fake()->unique()->numberBetween(100, 999),
                'plate_number' => strtoupper(fake()->bothify('???-####')),
                // Random expiration dates between 1 month ago and 2 years from now
                'franchise_expiry_date' => fake()->dateTimeBetween('-1 month', '+2 years')->format('Y-m-d'),
            ]);
        }
    }
}