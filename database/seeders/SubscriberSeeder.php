<?php

namespace Database\Seeders;

use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SubscriberSeeder extends Seeder
{
    /**
     * Development data only: 3 routes, a reader on two of them,
     * and about 14 subscribers per route (12 metered, 2 fixed).
     * Run with: php artisan db:seed --class=SubscriberSeeder
     */
    public function run(): void
    {
        Role::findOrCreate('collector', 'web');

        $readerA = User::updateOrCreate(
            ['email' => 'reader.a@ishtirak.test'],
            ['name' => 'Karim Mansour', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $readerA->assignRole('collector');

        $readerB = User::updateOrCreate(
            ['email' => 'reader.b@ishtirak.test'],
            ['name' => 'Hadi Nassar', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $readerB->assignRole('collector');

        $routes = [
            ['name' => 'Route A - Abou Samra', 'reader_id' => $readerA->id],
            ['name' => 'Route B - Mina', 'reader_id' => $readerB->id],
            ['name' => 'Route C - Old Souk', 'reader_id' => null],
        ];

        foreach ($routes as $data) {
            $route = ReadingRoute::firstOrCreate(['name' => $data['name']], ['reader_id' => $data['reader_id']]);

            if ($route->subscribers()->exists()) {
                continue;
            }

            Subscriber::factory()->count(12)->create(['route_id' => $route->id]);
            Subscriber::factory()->fixed()->count(2)->create(['route_id' => $route->id]);
        }
    }
}
