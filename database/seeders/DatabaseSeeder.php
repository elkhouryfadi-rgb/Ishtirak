<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run with: php artisan db:seed
     */
    public function run(): void
    {
        // Roles + one permission per page in config/pages.php, then the real owner account.
        $this->call([
            PermissionSeeder::class,
            OwnerSeeder::class,
        ]);

        if (! app()->environment(['local', 'testing'])) {
            return; // real accounts are created by the owner, never with a default password
        }

        // Local demo data: one account per role (password: "password") + routes and subscribers.
        $demo = [
            ['owner@ishtirak.test', 'Demo Owner', 'owner'],
            ['office@ishtirak.test', 'Demo Office', 'office_staff'],
            ['collector@ishtirak.test', 'Demo Collector', 'collector'],
        ];

        foreach ($demo as [$email, $name, $role]) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'is_active' => true]
            )->assignRole($role);
        }

        $this->call(SubscriberSeeder::class);
    }
}
