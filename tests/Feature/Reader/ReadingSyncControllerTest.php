<?php

namespace Tests\Feature\Reader;

use App\Http\Controllers\Api\Reader\ReadingSyncController;
use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ReadingSyncControllerTest extends TestCase
{
    private string $testUrl = '/__test/reader/readings/sync';

    protected function setUp(): void
    {
        parent::setUp();

        // This route exists only while running these tests.
        // It does not activate the real API.
        Route::post(
            $this->testUrl,
            ReadingSyncController::class
        );
    }

    private function validReading(): array
    {
        return [
            'client_uuid' => '123e4567-e89b-42d3-a456-426614174000',
            'subscriber_id' => 1,
            'current_value' => '1320.0',
            'note' => null,
            'recorded_at' => '2026-11-22T20:00:00Z',
        ];
    }

    private function authenticateTestUser(): void
    {
        // An in-memory test user.
        // No database account is created.
        $this->actingAs(new GenericUser([
            'id' => 999,
            'name' => 'Test Reader',
            'email' => 'reader@example.test',
        ]));
    }

    public function test_valid_batch_is_not_falsely_reported_as_synced(): void
    {
        $this->authenticateTestUser();

        $response = $this->postJson($this->testUrl, [
            'period' => '2026-11',
            'readings' => [
                $this->validReading(),
            ],
        ]);

        $response->assertStatus(503);

        $response->assertJson([
            'code' => 'SYNC_NOT_READY',
            'retryable' => true,
        ]);

        $this->assertNotEquals(
            'success',
            $response->json('code')
        );
    }

    public function test_unauthenticated_request_is_forbidden(): void
    {
        $response = $this->postJson($this->testUrl, [
            'period' => '2026-11',
            'readings' => [
                $this->validReading(),
            ],
        ]);

        $response->assertStatus(403);
    }

    public function test_invalid_reading_is_rejected(): void
    {
        $this->authenticateTestUser();

        $reading = $this->validReading();
        $reading['current_value'] = -10;

        $response = $this->postJson($this->testUrl, [
            'period' => '2026-11',
            'readings' => [$reading],
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'readings.0.current_value',
        ]);
    }

    public function test_batch_over_50_readings_is_rejected(): void
    {
        $this->authenticateTestUser();

        $response = $this->postJson($this->testUrl, [
            'period' => '2026-11',
            'readings' => array_fill(
                0,
                51,
                $this->validReading()
            ),
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'readings',
        ]);
    }

    public function test_missing_readings_are_rejected(): void
    {
        $this->authenticateTestUser();

        $response = $this->postJson(
            $this->testUrl,
            [
                'period' => '2026-11',
            ]
        );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'readings',
        ]);
    }
}