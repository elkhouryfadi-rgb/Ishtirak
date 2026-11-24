<?php

namespace Tests\Feature;

use App\Services\ReadingSyncPersistenceService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReaderSyncIntegrationTest extends TestCase
{
    /**
     * Verify that our tests use only temporary SQLite.
     */
    private function verifySafeDatabase(): void
    {
        $this->assertTrue(app()->environment('testing'));

        $this->assertSame(
            'sqlite',
            config('database.default')
        );

        $this->assertSame(
            ':memory:',
            config('database.connections.sqlite.database')
        );

        $this->assertSame(
            'sqlite',
            DB::connection()->getDriverName()
        );

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );
    }

    /**
     * Create temporary SQLite tables based on the
     * relevant fields in Mira's proposed schema.
     *
     * These are used only during testing.
     */
    private function createTestTables(): void
    {
        Schema::create('reading_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('reader_id')->nullable();
        });

        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('route_id');
            $table->string('full_name');
            $table->string('building');
            $table->string('billing_type');
            $table->string('meter_number')->nullable();
            $table->decimal('initial_reading', 10, 1)->nullable();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('billing_periods', function (Blueprint $table) {
            $table->id();
            $table->string('period')->unique();
            $table->string('status');
        });

        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->uuid('client_uuid')->unique();
            $table->unsignedBigInteger('subscriber_id');
            $table->unsignedBigInteger('billing_period_id');
            $table->unsignedBigInteger('reader_id');
            $table->decimal('previous_value', 10, 1);
            $table->decimal('current_value', 10, 1);
            $table->decimal('consumption_kwh', 10, 1);
            $table->boolean('is_flagged')->default(false);
            $table->string('note')->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->unique([
                'subscriber_id',
                'billing_period_id',
            ]);
        });
    }

    /**
     * Insert one assigned reader, route, subscriber,
     * and open billing period.
     */
    private function insertTestData(): void
    {
        DB::table('reading_routes')->insert([
            'id' => 7,
            'name' => 'Route A',
            'reader_id' => 10,
        ]);

        DB::table('subscribers')->insert([
            'id' => 25,
            'route_id' => 7,
            'full_name' => 'Test Subscriber',
            'building' => 'Building A',
            'billing_type' => 'metered',
            'meter_number' => 'M-025',
            'initial_reading' => '1200.0',
            'deleted_at' => null,
        ]);

        DB::table('billing_periods')->insert([
            'id' => 5,
            'period' => '2026-11',
            'status' => 'open',
        ]);
    }

    private function validReading(): array
    {
        return [
            'client_uuid' => '123e4567-e89b-42d3-a456-426614174000',
            'subscriber_id' => 25,
            'current_value' => '1320.0',
            'note' => null,
            'recorded_at' => '2026-11-22T20:00:00Z',
        ];
    }

    /**
     * Set up an isolated database for each integration test.
     */
    private function prepareDatabase(): void
    {
        $this->verifySafeDatabase();
        $this->createTestTables();
        $this->insertTestData();
    }

    // ---------------------------------------------------------
    // EXISTING TEST 1: DATABASE ISOLATION
    // ---------------------------------------------------------

    public function test_integration_database_is_isolated_sqlite_memory(): void
    {
        $this->verifySafeDatabase();

        $result = DB::select(
            'SELECT sqlite_version() AS version'
        );

        $this->assertCount(1, $result);
    }

    // ---------------------------------------------------------
    // EXISTING TEST 2: SUCCESSFUL READING
    // ---------------------------------------------------------

    public function test_valid_offline_reading_is_saved_to_database(): void
    {
        $this->prepareDatabase();

        $service = app(ReadingSyncPersistenceService::class);

        $reading = $this->validReading();

        $result = $service->syncOne(
            10,
            '2026-11',
            $reading
        );

        $this->assertSame('created', $result['status']);
        $this->assertSame('READING_SAVED', $result['code']);

        $this->assertSame(
            1,
            DB::table('readings')->count()
        );

        $saved = DB::table('readings')->first();

        $this->assertSame(
            $reading['client_uuid'],
            $saved->client_uuid
        );

        $this->assertSame(25, (int) $saved->subscriber_id);
        $this->assertSame(10, (int) $saved->reader_id);

        $this->assertEquals(
            1200.0,
            (float) $saved->previous_value
        );

        $this->assertEquals(
            1320.0,
            (float) $saved->current_value
        );

        $this->assertEquals(
            120.0,
            (float) $saved->consumption_kwh
        );
    }

    // ---------------------------------------------------------
    // EXISTING TEST 3: SAFE RETRY AFTER CLOSING
    // ---------------------------------------------------------

    public function test_identical_retry_after_period_closes_does_not_create_duplicate(): void
    {
        $this->prepareDatabase();

        $service = app(ReadingSyncPersistenceService::class);

        $reading = $this->validReading();

        $first = $service->syncOne(
            10,
            '2026-11',
            $reading
        );

        $this->assertSame('created', $first['status']);

        // Close the period after the first save.
        DB::table('billing_periods')
            ->where('id', 5)
            ->update([
                'status' => 'billed',
            ]);

        // Retry the identical reading.
        $retry = $service->syncOne(
            10,
            '2026-11',
            $reading
        );

        $this->assertSame(
            'duplicate',
            $retry['status']
        );

        $this->assertSame(
            'ALREADY_RECEIVED',
            $retry['code']
        );

        $this->assertSame(
            1,
            DB::table('readings')->count()
        );

        $this->assertSame(
            $reading['client_uuid'],
            DB::table('readings')->value('client_uuid')
        );
    }

    // ---------------------------------------------------------
    // NEW TEST 4: UNAUTHORIZED READER
    // ---------------------------------------------------------

    public function test_reader_cannot_save_reading_for_another_readers_route(): void
    {
        $this->prepareDatabase();

        $service = app(ReadingSyncPersistenceService::class);

        // Reader 99 is not assigned to Route A.
        $result = $service->syncOne(
            99,
            '2026-11',
            $this->validReading()
        );

        $this->assertSame(
            'rejected',
            $result['status']
        );

        $this->assertSame(
            'READER_ACCESS_DENIED',
            $result['code']
        );

        // An unauthorized request must save nothing.
        $this->assertSame(
            0,
            DB::table('readings')->count()
        );
    }

    // ---------------------------------------------------------
    // NEW TEST 5: SAME UUID WITH DIFFERENT VALUE
    // ---------------------------------------------------------

    public function test_same_uuid_with_changed_meter_value_is_rejected(): void
    {
        $this->prepareDatabase();

        $service = app(ReadingSyncPersistenceService::class);

        $original = $this->validReading();

        $first = $service->syncOne(
            10,
            '2026-11',
            $original
        );

        $this->assertSame('created', $first['status']);

        // The UUID stays the same, but the value changes.
        $changed = $original;
        $changed['current_value'] = '1500.0';

        $second = $service->syncOne(
            10,
            '2026-11',
            $changed
        );

        $this->assertSame(
            'rejected',
            $second['status']
        );

        $this->assertSame(
            'UUID_PAYLOAD_MISMATCH',
            $second['code']
        );

        // The original database record must remain intact.
        $this->assertSame(
            1,
            DB::table('readings')->count()
        );

        $saved = DB::table('readings')->first();

        $this->assertEquals(
            1320.0,
            (float) $saved->current_value
        );

        $this->assertEquals(
            120.0,
            (float) $saved->consumption_kwh
        );
    }

    // ---------------------------------------------------------
    // NEW TEST 6: DIFFERENT UUID, SAME SUBSCRIBER/MONTH
    // ---------------------------------------------------------

    public function test_second_uuid_for_same_subscriber_and_period_is_rejected(): void
    {
        $this->prepareDatabase();

        $service = app(ReadingSyncPersistenceService::class);

        $original = $this->validReading();

        $first = $service->syncOne(
            10,
            '2026-11',
            $original
        );

        $this->assertSame('created', $first['status']);

        // A new UUID cannot bypass the one-reading-per-month rule.
        $secondReading = $original;

        $secondReading['client_uuid'] =
            '123e4567-e89b-42d3-a456-426614174001';

        $secondReading['current_value'] = '1400.0';

        $second = $service->syncOne(
            10,
            '2026-11',
            $secondReading
        );

        $this->assertSame(
            'rejected',
            $second['status']
        );

        $this->assertSame(
            'SUBSCRIBER_PERIOD_CONFLICT',
            $second['code']
        );

        $this->assertSame(
            1,
            DB::table('readings')->count()
        );

        $this->assertSame(
            $original['client_uuid'],
            DB::table('readings')->value('client_uuid')
        );
    }

    // ---------------------------------------------------------
    // NEW TEST 7: NEW READING AFTER PERIOD CLOSES
    // ---------------------------------------------------------

    public function test_new_reading_cannot_be_saved_to_billed_period(): void
    {
        $this->prepareDatabase();

        $service = app(ReadingSyncPersistenceService::class);

        // Close November before any reading is submitted.
        DB::table('billing_periods')
            ->where('id', 5)
            ->update([
                'status' => 'billed',
            ]);

        $result = $service->syncOne(
            10,
            '2026-11',
            $this->validReading()
        );

        $this->assertSame(
            'rejected',
            $result['status']
        );

        $this->assertSame(
            'PERIOD_BILLED',
            $result['code']
        );

        // A billed period must receive no new readings.
        $this->assertSame(
            0,
            DB::table('readings')->count()
        );
    }
}