<?php

namespace Tests\Feature;

use App\Services\ReaderRouteDataService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class ReaderRouteDataIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->verifySafeDatabase();
        $this->createTestTables();
        $this->insertTestData();
    }

    /**
     * Never allow these integration tests to run
     * against MySQL or a persistent database.
     */
    private function verifySafeDatabase(): void
    {
        $connection = DB::connection();

        if (
            $connection->getDriverName() !== 'sqlite' ||
            $connection->getDatabaseName() !== ':memory:'
        ) {
            throw new RuntimeException(
                'These tests require an isolated SQLite in-memory database.'
            );
        }
    }

    /**
     * Create only the tables and columns required
     * for our isolated Reader Route tests.
     *
     * Names match Mira's proposed SQL schema.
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
            $table->string('phone')->nullable();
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
            $table->unsignedBigInteger('subscriber_id');
            $table->unsignedBigInteger('billing_period_id');
            $table->decimal('current_value', 10, 1);

            $table->unique([
                'subscriber_id',
                'billing_period_id',
            ]);
        });
    }

    /**
     * Create fictional data inside SQLite memory.
     *
     * Reader 10 owns Route A.
     * Reader 99 owns Route B.
     * Reader 12 owns an empty route.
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
            [
                'id' => 9,
                'name' => 'Empty Route',
                'reader_id' => 12,
            ],
        ]);

        DB::table('billing_periods')->insert([
            [
                'id' => 3,
                'period' => '2026-09',
                'status' => 'billed',
            ],
            [
                'id' => 4,
                'period' => '2026-10',
                'status' => 'billed',
            ],
            [
                'id' => 5,
                'period' => '2026-11',
                'status' => 'open',
            ],
        ]);

        DB::table('subscribers')->insert([
            [
                'id' => 25,
                'route_id' => 7,
                'full_name' => 'Test Subscriber A',
                'building' => 'Building A',
                'phone' => '00000001',
                'billing_type' => 'metered',
                'meter_number' => 'M-025',
                'initial_reading' => '1100.0',
                'deleted_at' => null,
            ],
            [
                'id' => 26,
                'route_id' => 7,
                'full_name' => 'Test Subscriber B',
                'building' => 'Building B',
                'phone' => '00000002',
                'billing_type' => 'metered',
                'meter_number' => 'M-026',
                'initial_reading' => '500.0',
                'deleted_at' => null,
            ],
            [
                'id' => 27,
                'route_id' => 7,
                'full_name' => 'Fixed Billing Subscriber',
                'building' => 'Building C',
                'phone' => '00000003',
                'billing_type' => 'fixed',
                'meter_number' => null,
                'initial_reading' => null,
                'deleted_at' => null,
            ],
            [
                'id' => 28,
                'route_id' => 7,
                'full_name' => 'Deleted Subscriber',
                'building' => 'Building D',
                'phone' => '00000004',
                'billing_type' => 'metered',
                'meter_number' => 'M-028',
                'initial_reading' => '100.0',
                'deleted_at' => '2026-10-01 12:00:00',
            ],
            [
                'id' => 30,
                'route_id' => 8,
                'full_name' => 'Other Route Subscriber',
                'building' => 'Building E',
                'phone' => '00000005',
                'billing_type' => 'metered',
                'meter_number' => 'M-030',
                'initial_reading' => '300.0',
                'deleted_at' => null,
            ],
        ]);

        DB::table('readings')->insert([
            [
                'id' => 31,
                'subscriber_id' => 25,
                'billing_period_id' => 3,
                'current_value' => '1200.0',
            ],
            [
                'id' => 32,
                'subscriber_id' => 25,
                'billing_period_id' => 4,
                'current_value' => '1250.5',
            ],
            [
                'id' => 33,
                'subscriber_id' => 25,
                'billing_period_id' => 5,
                'current_value' => '1300.0',
            ],
        ]);
    }

    private function service(): ReaderRouteDataService
    {
        return app(ReaderRouteDataService::class);
    }

    public function test_reader_receives_only_active_metered_subscribers(): void
    {
        $result = $this->service()->loadForReader(10);

        $this->assertSame(7, $result['route']['id']);
        $this->assertSame('Route A', $result['route']['name']);
        $this->assertSame('2026-11', $result['period']);
        $this->assertSame(2, $result['total']);

        $ids = array_column($result['subscribers'], 'id');

        $this->assertSame([25, 26], $ids);

        // Never include private contact information.
        foreach ($result['subscribers'] as $subscriber) {
            $this->assertArrayNotHasKey('phone', $subscriber);
            $this->assertArrayNotHasKey(
                'initial_reading',
                $subscriber
            );
            $this->assertArrayNotHasKey(
                'deleted_at',
                $subscriber
            );
        }
    }

    public function test_previous_value_uses_latest_earlier_period(): void
    {
        $result = $this->service()->loadForReader(10);

        $subscribers = collect($result['subscribers'])
            ->keyBy('id');

        // September = 1200.0
        // October = 1250.5
        // November = 1300.0
        //
        // November is the open period, so October's
        // value must be used as the previous reading.
        $this->assertSame(
            '1250.5',
            $subscribers->get(25)['previous']
        );

        // Subscriber 26 has no earlier reading.
        // Its initial meter reading must be used.
        $this->assertSame(
            '500.0',
            $subscribers->get(26)['previous']
        );
    }

    public function test_other_reader_receives_only_their_route(): void
    {
        $result = $this->service()->loadForReader(99);

        $this->assertSame(8, $result['route']['id']);
        $this->assertSame('Route B', $result['route']['name']);
        $this->assertSame(1, $result['total']);

        $this->assertSame(
            [30],
            array_column($result['subscribers'], 'id')
        );
    }

    public function test_reader_with_empty_route_receives_empty_list(): void
    {
        $result = $this->service()->loadForReader(12);

        $this->assertSame(9, $result['route']['id']);
        $this->assertSame(0, $result['total']);
        $this->assertSame([], $result['subscribers']);
    }

    public function test_reader_without_assigned_route_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        $this->expectExceptionMessage(
            'Exactly one assigned reading route is required.'
        );

        $this->service()->loadForReader(55);
    }

    public function test_multiple_assigned_routes_are_rejected(): void
    {
        DB::table('reading_routes')->insert([
            'id' => 11,
            'name' => 'Extra Route',
            'reader_id' => 10,
        ]);

        $this->expectException(RuntimeException::class);

        $this->expectExceptionMessage(
            'Exactly one assigned reading route is required.'
        );

        $this->service()->loadForReader(10);
    }

    public function test_missing_open_billing_period_is_rejected(): void
    {
        DB::table('billing_periods')
            ->where('id', 5)
            ->update(['status' => 'billed']);

        $this->expectException(RuntimeException::class);

        $this->expectExceptionMessage(
            'Exactly one open billing period is required.'
        );

        $this->service()->loadForReader(10);
    }

    public function test_multiple_open_billing_periods_are_rejected(): void
    {
        DB::table('billing_periods')->insert([
            'id' => 6,
            'period' => '2026-12',
            'status' => 'open',
        ]);

        $this->expectException(RuntimeException::class);

        $this->expectExceptionMessage(
            'Exactly one open billing period is required.'
        );

        $this->service()->loadForReader(10);
    }

    public function test_invalid_reader_id_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        $this->expectExceptionMessage(
            'A valid authenticated reader is required.'
        );

        $this->service()->loadForReader(0);
    }
}