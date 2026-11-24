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
     * Verify that the test database is isolated.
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
     * Create test-only tables based on the relevant
     * fields in Mira's proposed database schema.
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

    public function test_integration_database_is_isolated_sqlite_memory(): void
    {
        $this->verifySafeDatabase();

        $result = DB::select(
            'SELECT sqlite_version() AS version'
        );

        $this->assertCount(1, $result);
    }

    public function test_valid_offline_reading_is_saved_to_database(): void
    {
        $this->verifySafeDatabase();

        $this->createTestTables();
        $this->insertTestData();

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

    public function test_identical_retry_after_period_closes_does_not_create_duplicate(): void
    {
        $this->verifySafeDatabase();

        $this->createTestTables();
        $this->insertTestData();

        $service = app(ReadingSyncPersistenceService::class);

        $reading = $this->validReading();

        // The first synchronization succeeds.
        $first = $service->syncOne(
            10,
            '2026-11',
            $reading
        );

        $this->assertSame('created', $first['status']);

        // The billing period closes after the reading
        // was saved but before the phone gets confirmation.
        DB::table('billing_periods')
            ->where('id', 5)
            ->update([
                'status' => 'billed',
            ]);

        // The phone reconnects and retries the exact
        // same reading using the original UUID.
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

        // The database must still contain one reading.
        $this->assertSame(
            1,
            DB::table('readings')->count()
        );

        $this->assertSame(
            $reading['client_uuid'],
            DB::table('readings')->value('client_uuid')
        );
    }
}