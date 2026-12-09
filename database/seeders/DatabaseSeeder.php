<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['owner', 'office_staff', 'reader', 'collector'] as $name) {
            Role::findOrCreate($name, 'web');
        }

        if (! app()->environment(['local', 'testing'])) {
            return; // roles only; real accounts are created by the owner, never with a default password
        }

        User::firstOrCreate(
            ['email' => 'owner@ishtirak.test'],
            ['name' => 'Demo Owner', 'password' => 'password', 'is_active' => true]
        )->assignRole('owner');
    }
}
