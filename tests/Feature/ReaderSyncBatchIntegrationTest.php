<?php

namespace Tests\Feature;

use App\Services\ReadingSyncPersistenceService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReaderSyncBatchIntegrationTest extends TestCase
{
    use \Tests\UsesInMemorySqlite;

    /**
     * l tests 3a SQLite temporary, ma mn2arreb 3al local MySQL.
     */
    private function verifySafeDatabase(): void
    {
        $this->assertTrue(
            app()->environment('testing')
        );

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
     * tables temporary b nafs fields l relevant men schema Mira.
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
     * reader 10 3ando route A (3 subscribers), w reader 99 route B (1 subscriber).
     */
    private function insertTestData(): void
    {
        DB::table('reading_routes')->insert([
            [
                'id' => 7,
                'name' => 'Route A',
                'reader_id' => 10,
            ],
            [
                'id' => 8,
                'name' => 'Route B',
                'reader_id' => 99,
            ],
        ]);

        DB::table('subscribers')->insert([
            [
                'id' => 25,
                'route_id' => 7,
                'full_name' => 'Subscriber 25',
                'building' => 'Building A',
                'billing_type' => 'metered',
                'meter_number' => 'M-025',
                'initial_reading' => '1200.0',
                'deleted_at' => null,
            ],
            [
                'id' => 26,
                'route_id' => 7,
                'full_name' => 'Subscriber 26',
                'building' => 'Building A',
                'billing_type' => 'metered',
                'meter_number' => 'M-026',
                'initial_reading' => '500.0',
                'deleted_at' => null,
            ],
            [
                'id' => 27,
                'route_id' => 7,
                'full_name' => 'Subscriber 27',
                'building' => 'Building A',
                'billing_type' => 'metered',
                'meter_number' => 'M-027',
                'initial_reading' => '900.0',
                'deleted_at' => null,
            ],
            [
                'id' => 30,
                'route_id' => 8,
                'full_name' => 'Subscriber 30',
                'building' => 'Building B',
                'billing_type' => 'metered',
                'meter_number' => 'M-030',
                'initial_reading' => '100.0',
                'deleted_at' => null,
            ],
        ]);

        DB::table('billing_periods')->insert([
            'id' => 5,
            'period' => '2026-11',
            'status' => 'open',
        ]);
    }

    private function prepareDatabase(): void
    {
        // mnetsakkad SQLite abel l tables
        $this->verifySafeDatabase();

        $this->createTestTables();
        $this->insertTestData();
    }

    /**
     * sample offline reading lal tests.
     */
    private function reading(
        int $subscriberId,
        string $uuid,
        string $currentValue
    ): array {
        return [
            'client_uuid' => $uuid,
            'subscriber_id' => $subscriberId,
            'current_value' => $currentValue,
            'note' => null,
            'recorded_at' => '2026-11-22T20:00:00Z',
        ];
    }

    /**
     * test 1: kel l readings bten7afaz.
     */
    public function test_batch_completes_when_all_readings_are_saved(): void
    {
        $this->prepareDatabase();

        $service = app(
            ReadingSyncPersistenceService::class
        );

        $readings = [
            $this->reading(
                25,
                '123e4567-e89b-42d3-a456-426614174000',
                '1320.0'
            ),
            $this->reading(
                26,
                '123e4567-e89b-42d3-a456-426614174001',
                '620.0'
            ),
        ];

        $result = $service->syncBatch(
            10,
            '2026-11',
            $readings
        );

        $this->assertSame(
            'completed',
            $result['status']
        );

        $this->assertSame(2, $result['total']);
        $this->assertSame(2, $result['created']);
        $this->assertSame(0, $result['duplicates']);
        $this->assertSame(0, $result['rejected']);

        $this->assertCount(
            2,
            $result['results']
        );

        $this->assertSame(
            'created',
            $result['results'][0]['status']
        );

        $this->assertSame(
            'created',
            $result['results'][1]['status']
        );

        $this->assertSame(
            2,
            DB::table('readings')->count()
        );

        $this->assertDatabaseHas('readings', [
            'subscriber_id' => 25,
            'reader_id' => 10,
        ]);

        $this->assertDatabaseHas('readings', [
            'subscriber_id' => 26,
            'reader_id' => 10,
        ]);
    }

    /**
     * test 2: ba3d l readings btizbat w ba3da btitrafad.
     * lezim result la kel reading.
     */
    public function test_batch_returns_partial_results_without_losing_successful_readings(): void
    {
        $this->prepareDatabase();

        $service = app(
            ReadingSyncPersistenceService::class
        );

        $existing = $this->reading(
            25,
            '123e4567-e89b-42d3-a456-426614174000',
            '1320.0'
        );

        // reading saved bas l phone ma woslo reply

        $first = $service->syncOne(
            10,
            '2026-11',
            $existing
        );

        $this->assertSame(
            'created',
            $first['status']
        );

        $batch = [
            // saved abel, lezim duplicate
            $existing,

            // reading jdide sah, lezim created
            $this->reading(
                26,
                '123e4567-e89b-42d3-a456-426614174001',
                '620.0'
            ),

            // subscriber mesh elo, reject
            $this->reading(
                30,
                '123e4567-e89b-42d3-a456-426614174002',
                '150.0'
            ),

            // value a2al bala note, reject
            $this->reading(
                27,
                '123e4567-e89b-42d3-a456-426614174003',
                '850.0'
            ),
        ];

        $result = $service->syncBatch(
            10,
            '2026-11',
            $batch
        );

        $this->assertSame(
            'partial',
            $result['status']
        );

        $this->assertSame(4, $result['total']);
        $this->assertSame(1, $result['created']);
        $this->assertSame(1, $result['duplicates']);
        $this->assertSame(2, $result['rejected']);

        $this->assertCount(
            4,
            $result['results']
        );

        $this->assertSame(
            'duplicate',
            $result['results'][0]['status']
        );

        $this->assertSame(
            'ALREADY_RECEIVED',
            $result['results'][0]['code']
        );

        $this->assertSame(
            'created',
            $result['results'][1]['status']
        );

        $this->assertSame(
            'READING_SAVED',
            $result['results'][1]['code']
        );

        $this->assertSame(
            'READER_ACCESS_DENIED',
            $result['results'][2]['code']
        );

        $this->assertSame(
            'INVALID_METER_READING',
            $result['results'][3]['code']
        );

        // byeb2a bas l original w l reading jdide

        $this->assertSame(
            2,
            DB::table('readings')->count()
        );

        $this->assertSame(
            0,
            DB::table('readings')
                ->whereIn('subscriber_id', [27, 30])
                ->count()
        );

        $this->assertDatabaseHas('readings', [
            'subscriber_id' => 25,
        ]);

        $this->assertDatabaseHas('readings', [
            'subscriber_id' => 26,
        ]);
    }

    /**
     * test 3: iza l period billed, ma men2bal readings jdide.
     */
    public function test_batch_is_rejected_when_no_readings_can_be_saved(): void
    {
        $this->prepareDatabase();

        $service = app(
            ReadingSyncPersistenceService::class
        );

        DB::table('billing_periods')
            ->where('id', 5)
            ->update([
                'status' => 'billed',
            ]);

        $batch = [
            $this->reading(
                25,
                '123e4567-e89b-42d3-a456-426614174010',
                '1320.0'
            ),
            $this->reading(
                26,
                '123e4567-e89b-42d3-a456-426614174011',
                '620.0'
            ),
        ];

        $result = $service->syncBatch(
            10,
            '2026-11',
            $batch
        );

        $this->assertSame(
            'rejected',
            $result['status']
        );

        $this->assertSame(2, $result['total']);
        $this->assertSame(0, $result['created']);
        $this->assertSame(0, $result['duplicates']);
        $this->assertSame(2, $result['rejected']);

        $this->assertCount(
            2,
            $result['results']
        );

        $this->assertSame(
            'PERIOD_BILLED',
            $result['results'][0]['code']
        );

        $this->assertSame(
            'PERIOD_BILLED',
            $result['results'][1]['code']
        );

        $this->assertSame(
            0,
            DB::table('readings')->count()
        );
    }
}