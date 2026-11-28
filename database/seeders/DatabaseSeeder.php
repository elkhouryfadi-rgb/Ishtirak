<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run with: php artisan db:seed
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            OwnerSeeder::class,
        ]);
    }
}
