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
        $customers = \App\Models\Customer::factory(10)->create();
        $services = \App\Models\Service::factory(5)->create();

        \App\Models\Appointment::factory(20)->create([
            'customer_id' => fn() => $customers->random()->id,
            'service_id' => fn() => $services->random()->id,
        ]);
    }
}
