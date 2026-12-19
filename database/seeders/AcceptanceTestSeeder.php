<?php

namespace Database\Seeders;

use App\Models\BillingPeriod;
use App\Models\Reading;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * PRD section 6 dataset. Deterministic: subscriber i always gets the same values.
 * Usage: (new AcceptanceTestSeeder)->run('0.4000')  or  php artisan db:seed --class=AcceptanceTestSeeder
 */
class AcceptanceTestSeeder extends Seeder
{
    public function run(string $kwhPrice = '0.4000'): void
    {
        foreach (['owner', 'office_staff', 'reader', 'collector'] as $name) {
            Role::findOrCreate($name, 'web');
        }

        $user = fn (string $email, string $name, string $role) => tap(
            User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => 'password', 'is_active' => true]),
            fn (User $u) => $u->assignRole($role)
        );

        $user('owner@ishtirak.test', 'Test Owner', 'owner');
        $user('collector@ishtirak.test', 'Test Collector', 'collector');
        $readerA = $user('reader.a@ishtirak.test', 'Reader A', 'reader');
        $readerB = $user('reader.b@ishtirak.test', 'Reader B', 'reader');

        $routeA = ReadingRoute::create(['name' => 'Route A', 'reader_id' => $readerA->id]);
        $routeB = ReadingRoute::create(['name' => 'Route B', 'reader_id' => $readerB->id]);

        $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => $kwhPrice, 'currency' => 'USD', 'lbp_rate' => '89500']);
        $period->tariffRates()->createMany([
            ['amperage' => 5, 'metered_fixed_fee' => '5.00', 'fixed_flat_amount' => '25.00'],
            ['amperage' => 10, 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00'],
        ]);

        foreach (range(1, 300) as $i) {
            $route = $i <= 150 ? $routeA : $routeB;
            $reader = $i <= 150 ? $readerA : $readerB;
            $fixed = $i % 15 === 0;
            $amperage = $i % 2 === 0 ? 10 : 5;

            $initial10 = (1000 + $i * 7) * 10; // meter value in tenths of a kWh

            $subscriber = Subscriber::create([
                'route_id' => $route->id,
                'full_name' => sprintf('Test Subscriber %03d', $i),
                'building' => 'Bldg '.(($i % 12) + 1),
                'billing_type' => $fixed ? 'fixed' : 'metered',
                'amperage' => $amperage,
                'meter_number' => $fixed ? null : sprintf('M-%04d', $i),
                'initial_reading' => $fixed ? null : self::tenths($initial10),
            ]);

            if ($fixed) {
                continue;
            }

            $consumption10 = self::consumptionTenths($i);

            Reading::create([
                'client_uuid' => (string) Str::uuid(),
                'subscriber_id' => $subscriber->id,
                'billing_period_id' => $period->id,
                'reader_id' => $reader->id,
                'previous_value' => self::tenths($initial10),
                'current_value' => self::tenths($initial10 + $consumption10),
                'consumption_kwh' => self::tenths($consumption10),
                'is_flagged' => false,
                'recorded_at' => now(),
            ]);
        }
    }

    /** Consumption of subscriber i in tenths of a kWh: 10.0 to 99.9 kWh, many with a decimal. */
    public static function consumptionTenths(int $i): int
    {
        return 100 + ($i * 37 % 900);
    }

    public static function tenths(int $value): string
    {
        return sprintf('%d.%d', intdiv($value, 10), $value % 10);
    }
}
