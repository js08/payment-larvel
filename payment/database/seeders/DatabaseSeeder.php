<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Pump;
use App\Models\Payment;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // 1. Create 50 Fake Stores
        // 2. For each store, create 8 gas pumps
        Store::factory(50)
            ->has(Pump::factory()->count(8))
            ->create();

        // 3. Create 1,000 Fake Payments to test our "Heavy Lifter"
        Payment::factory(1000)->create();
    }
}
