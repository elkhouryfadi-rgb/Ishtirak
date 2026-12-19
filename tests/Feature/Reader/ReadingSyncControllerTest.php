<?php

namespace Tests\Feature\Reader;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReadingSyncControllerTest extends TestCase
{
    use RefreshDatabase;

    private string $apiUrl = '/api/reader/readings/sync';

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

    private function createPeriod(string $status = 'open'): void
    {
        DB::table('billing_periods')->insert([
            'period' => '2026-12',
            'kwh_price' => '0.2500',
            'status' => $status,
        ]);
    }

    private function createSubscriber(
        User $reader,
        string $routeName = 'Test Route'
    ): int {
        $routeId = DB::table('reading_routes')->insertGetId([
            'name' => $routeName,
            'reader_id' => $reader->id,
        ]);

        return DB::table('subscribers')->insertGetId([
            'route_id' => $routeId,
            'full_name' => 'Test Subscriber',
            'building' => 'Block A',
            'billing_type' => 'metered',
            'amperage' => 10,
            'meter_number' => 'M-' . $routeId,
            'initial_reading' => '1200.0',
        ]);
    }

    private function reading(
        int $subscriberId,
        string $uuid = '123e4567-e89b-42d3-a456-426614174000'
    ): array {
        return [
            'client_uuid' => $uuid,
            'subscriber_id' => $subscriberId,
            'current_value' => '1320.0',
            'note' => null,
            'recorded_at' => '2026-12-04T10:00:00Z',
        ];
    }

    private function batch(array $readings): array
    {
        return [
            'period' => '2026-12',
            'readings' => $readings,
        ];
    }

    public function test_guest_cannot_sync(): void
    {
        $this->postJson(
            $this->apiUrl,
            $this->batch([$this->reading(1)])
        )->assertStatus(401);
    }

    public function test_non_reader_cannot_sync(): void
    {
        Role::findOrCreate('office_staff', 'web');

        $user = User::factory()->create([
            'is_active' => true,
        ]);

        $user->assignRole('office_staff');

        $this->actingAs($user)->postJson(
            $this->apiUrl,
            $this->batch([$this->reading(1)])
        )->assertStatus(403);
    }

    public function test_valid_reading_is_saved(): void
    {
        $reader = $this->loginAsReader();
        $this->createPeriod();
        $subscriberId = $this->createSubscriber($reader);

        $response = $this->postJson(
            $this->apiUrl,
            $this->batch([$this->reading($subscriberId)])
        );

        $response->assertOk();
        $response->assertJsonPath('status', 'completed');
        $response->assertJsonPath('created', 1);
        $response->assertJsonPath('results.0.status', 'created');

        $this->assertDatabaseHas('readings', [
            'subscriber_id' => $subscriberId,
            'reader_id' => $reader->id,
            'current_value' => '1320.0',
            'consumption_kwh' => '120.0',
        ]);
    }

    public function test_retry_does_not_duplicate_reading(): void
    {
        $reader = $this->loginAsReader();
        $this->createPeriod();
        $subscriberId = $this->createSubscriber($reader);

        $payload = $this->batch([
            $this->reading($subscriberId),
        ]);

        $this->postJson($this->apiUrl, $payload)
            ->assertJsonPath('created', 1);

        $this->postJson($this->apiUrl, $payload)
            ->assertOk()
            ->assertJsonPath('duplicates', 1)
            ->assertJsonPath('results.0.code', 'ALREADY_RECEIVED');

        $this->assertSame(1, DB::table('readings')->count());
    }

    public function test_reader_cannot_sync_another_readers_subscriber(): void
    {
        $reader = $this->loginAsReader();
        $this->createPeriod();

        $otherReader = User::factory()->create([
            'is_active' => true,
        ]);

        $subscriberId = $this->createSubscriber(
            $otherReader,
            'Other Route'
        );

        $this->postJson(
            $this->apiUrl,
            $this->batch([$this->reading($subscriberId)])
        )->assertOk()
            ->assertJsonPath('rejected', 1)
            ->assertJsonPath(
                'results.0.code',
                'READER_ACCESS_DENIED'
            );

        $this->assertSame(0, DB::table('readings')->count());
    }

    public function test_invalid_value_is_rejected(): void
    {
        $reader = $this->loginAsReader();
        $this->createPeriod();
        $subscriberId = $this->createSubscriber($reader);

        $reading = $this->reading($subscriberId);
        $reading['current_value'] = -10;

        $this->postJson(
            $this->apiUrl,
            $this->batch([$reading])
        )->assertStatus(422)
            ->assertJsonValidationErrors([
                'readings.0.current_value',
            ]);

        $this->assertSame(0, DB::table('readings')->count());
    }

    public function test_closed_period_rejects_new_reading(): void
    {
        $reader = $this->loginAsReader();
        $this->createPeriod('billed');
        $subscriberId = $this->createSubscriber($reader);

        $this->postJson(
            $this->apiUrl,
            $this->batch([$this->reading($subscriberId)])
        )->assertOk()
            ->assertJsonPath('rejected', 1)
            ->assertJsonPath(
                'results.0.code',
                'PERIOD_BILLED'
            );

        $this->assertSame(0, DB::table('readings')->count());
    }
}
