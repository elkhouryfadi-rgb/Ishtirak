<?php

namespace Tests\Feature\Reader;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReaderRouteControllerTest extends TestCase
{
    use RefreshDatabase;

    private string $apiUrl = '/api/reader/route';

    private function loginAsReader(): User
    {
        Role::findOrCreate('reader', 'web');

        $reader = User::factory()->create([
            'is_active' => true,
        ]);

        $reader->assignRole('reader');
        $this->actingAs($reader);

        return $reader;
    }

    private function createOpenPeriod(): void
    {
        DB::table('billing_periods')->insert([
            'period' => '2026-12',
            'kwh_price' => '0.2500',
            'status' => 'open',
        ]);
    }

    private function assignRoute(User $reader): int
    {
        return DB::table('reading_routes')->insertGetId([
            'name' => 'Route A',
            'reader_id' => $reader->id,
        ]);
    }

    public function test_guest_cannot_load_reader_route(): void
    {
        $this->getJson($this->apiUrl)->assertStatus(401);
    }

    public function test_non_reader_cannot_load_reader_route(): void
    {
        Role::findOrCreate('office_staff', 'web');

        $user = User::factory()->create([
            'is_active' => true,
        ]);

        $user->assignRole('office_staff');

        $this->actingAs($user)
            ->getJson($this->apiUrl)
            ->assertStatus(403);
    }

    public function test_assigned_reader_loads_real_subscribers(): void
    {
        $reader = $this->loginAsReader();
        $this->createOpenPeriod();

        $routeId = $this->assignRoute($reader);

        DB::table('subscribers')->insert([
            [
                'route_id' => $routeId,
                'full_name' => 'Test Subscriber',
                'building' => 'Block A',
                'phone' => '03000000',
                'billing_type' => 'metered',
                'amperage' => 10,
                'meter_number' => 'M-101',
                'initial_reading' => '500.0',
            ],
            [
                'route_id' => $routeId,
                'full_name' => 'Fixed Subscriber',
                'building' => 'Block B',
                'phone' => null,
                'billing_type' => 'fixed',
                'amperage' => 10,
                'meter_number' => null,
                'initial_reading' => null,
            ],
        ]);

        $response = $this->getJson($this->apiUrl);

        $response->assertOk();
        $response->assertJsonPath('reader_id', $reader->id);
        $response->assertJsonPath('route.id', $routeId);
        $response->assertJsonPath('period', '2026-12');
        $response->assertJsonPath('total', 1);
        $response->assertJsonPath(
            'subscribers.0.name',
            'Test Subscriber'
        );
        $response->assertJsonPath(
            'subscribers.0.previous',
            '500.0'
        );
        $response->assertJsonMissingPath('subscribers.0.phone');
        $response->assertJsonMissingPath('subscribers.0.initial_reading');
    }

    public function test_reader_without_route_gets_safe_error(): void
    {
        $this->loginAsReader();
        $this->createOpenPeriod();

        $response = $this->getJson($this->apiUrl);

        $response->assertStatus(409);
        $response->assertJsonPath(
            'code',
            'ROUTE_UNAVAILABLE'
        );
        $response->assertJsonMissingPath('subscribers');
    }

    public function test_reader_without_open_period_gets_safe_error(): void
    {
        $reader = $this->loginAsReader();
        $this->assignRoute($reader);

        $response = $this->getJson($this->apiUrl);

        $response->assertStatus(409);
        $response->assertJsonPath(
            'code',
            'ROUTE_UNAVAILABLE'
        );
    }
}
