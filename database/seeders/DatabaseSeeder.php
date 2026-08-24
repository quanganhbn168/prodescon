<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $seeders = [
            RoleAndPermissionSeeder::class,
            ProdesconsFoundationSeeder::class,
        ];

        $seeders[] = app()->environment('testing')
            ? TestingContentSeeder::class
            : UserSeeder::class;

        $this->call($seeders);
    }
}
