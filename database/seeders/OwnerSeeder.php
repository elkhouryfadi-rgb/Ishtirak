<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Creates the owner account if it does not exist yet.
 * Set OWNER_NAME, OWNER_EMAIL and OWNER_PASSWORD in .env first;
 * if OWNER_PASSWORD is empty a random one is generated and printed once.
 */
class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('OWNER_EMAIL', 'owner@ishtirak.local');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Owner {$email} already exists, nothing changed.");

            return;
        }

        $password = env('OWNER_PASSWORD') ?: Str::password(14, symbols: false);

        $owner = User::create([
            'name' => env('OWNER_NAME', 'Owner'),
            'email' => $email,
            'password' => $password,
            'is_active' => true,
        ]);
        $owner->assignRole('owner');

        $this->command?->warn("Owner created: {$email}");
        if (! env('OWNER_PASSWORD')) {
            $this->command?->warn("Generated password (save it now, it is not shown again): {$password}");
        }
    }
}
