<?php

namespace Tests\Feature\Reader;

use App\Http\Controllers\Api\Reader\ReadingSyncController;
use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ReadingSyncControllerTest extends TestCase
{
    private string $testUrl = '/__test/reader/readings/sync';

    private string $apiUrl = '/api/reader/readings/sync';

    protected function setUp(): void
    {
        parent::setUp();

        // Temporary endpoint for testing request validation.
        // It does not replace the actual registered API route.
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

    private function validBatch(): array
    {
        return [
            'period' => '2026-11',
            'readings' => [
                $this->validReading(),
            ],
        ];
    }

    private function authenticateTestUser(): void
    {
        // In-memory user, no real database account.
        $this->actingAs(new GenericUser([
            'id' => 999,
            'name' => 'Test Reader',
            'email' => 'reader@example.test',
        ]));
    }

    public function test_valid_batch_is_not_falsely_reported_as_synced(): void
    {
        $this->authenticateTestUser();

        $response = $this->postJson(
            $this->testUrl,
            $this->validBatch()
        );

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
        // This temporary route has no auth middleware.
        // FormRequest authorization must reject the guest.
        $response = $this->postJson(
            $this->testUrl,
            $this->validBatch()
        );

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

    // ---------------------------------------------------------
    // NEW TESTS: REAL REGISTERED API ENDPOINT
    // ---------------------------------------------------------

    public function test_real_api_rejects_unauthenticated_requests(): void
    {
        $response = $this->postJson(
            $this->apiUrl,
            $this->validBatch()
        );

        $response->assertStatus(401);

        $response->assertJson([
            'message' => 'Unauthenticated.',
        ]);
    }

    public function test_real_api_stays_disabled_for_authenticated_users(): void
    {
        $this->authenticateTestUser();

        $response = $this->postJson(
            $this->apiUrl,
            $this->validBatch()
        );

        $response->assertStatus(503);

        $response->assertJson([
            'code' => 'SYNC_NOT_READY',
            'retryable' => true,
        ]);

        $this->assertSame(
            'SYNC_NOT_READY',
            $response->json('code')
        );
    }
}