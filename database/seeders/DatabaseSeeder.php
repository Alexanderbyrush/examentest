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
            RoleSeeder::class,
            UserSeeder::class,
            RoleUserSeeder::class,
            DeliverySeeder::class,
            VehicleSeeder::class,
            CompanySeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            ServiceSeeder::class,
            CartSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
