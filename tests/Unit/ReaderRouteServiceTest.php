<?php

namespace Tests\Unit;

use App\Services\ReaderRouteService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ReaderRouteServiceTest extends TestCase
{
    private ReaderRouteService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ReaderRouteService();
    }

    private function meteredSubscriber(
        array $changes = []
    ): array {
        return array_merge([
            'id' => 11,
            'full_name' => 'Test Subscriber',
            'building' => 'Building A',
            'billing_type' => 'metered',
            'meter_number' => 'M-011',
            'previous_value' => '1200.0',
            'phone' => '03000000',
            'route_id' => 7,
        ], $changes);
    }

    private function prepare(
        array $subscribers,
        int $routeId = 7,
        string $routeName = 'Route A',
        string $period = '2026-11'
    ): array {
        return $this->service->prepareRoute(
            $routeId,
            $routeName,
            $period,
            $subscribers
        );
    }

    public function test_valid_route_is_prepared_correctly(): void
    {
        $result = $this->prepare([
            $this->meteredSubscriber(),
        ]);

        $this->assertSame([
            'id' => 7,
            'name' => 'Route A',
        ], $result['route']);

        $this->assertSame(
            '2026-11',
            $result['period']
        );

        $this->assertSame(1, $result['total']);

        $this->assertSame([
            'id' => 11,
            'name' => 'Test Subscriber',
            'building' => 'Building A',
            'meter' => 'M-011',
            'previous' => '1200.0',
        ], $result['subscribers'][0]);
    }

    public function test_fixed_billing_subscribers_are_excluded(): void
    {
        $result = $this->prepare([
            $this->meteredSubscriber(),

            [
                'id' => 12,
                'billing_type' => 'fixed',
                'full_name' => 'Fixed Subscriber',
            ],
        ]);

        $this->assertSame(1, $result['total']);
        $this->assertCount(1, $result['subscribers']);

        $this->assertSame(
            11,
            $result['subscribers'][0]['id']
        );
    }

    public function test_private_subscriber_information_is_excluded(): void
    {
        $result = $this->prepare([
            $this->meteredSubscriber([
                'phone' => '03123456',
                'email' => 'private@example.test',
            ]),
        ]);

        $subscriber = $result['subscribers'][0];

        $this->assertArrayNotHasKey(
            'phone',
            $subscriber
        );

        $this->assertArrayNotHasKey(
            'email',
            $subscriber
        );

        $this->assertArrayNotHasKey(
            'route_id',
            $subscriber
        );
    }

    public function test_previous_meter_value_is_formatted_correctly(): void
    {
        $result = $this->prepare([
            $this->meteredSubscriber([
                'previous_value' => '1200.5',
            ]),
        ]);

        $this->assertSame(
            '1200.5',
            $result['subscribers'][0]['previous']
        );
    }

    public function test_empty_route_is_allowed(): void
    {
        $result = $this->prepare([]);

        $this->assertSame(0, $result['total']);

        $this->assertSame(
            [],
            $result['subscribers']
        );
    }

    public function test_invalid_route_id_is_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([], 0);
    }

    public function test_blank_route_name_is_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([], 7, '   ');
    }

    public function test_invalid_billing_period_is_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare(
            [],
            7,
            'Route A',
            '2026-13'
        );
    }

    public function test_missing_subscriber_id_is_rejected(): void
    {
        $subscriber = $this->meteredSubscriber();

        unset($subscriber['id']);

        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([$subscriber]);
    }

    public function test_duplicate_subscriber_ids_are_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([
            $this->meteredSubscriber(),

            $this->meteredSubscriber([
                'meter_number' => 'M-012',
            ]),
        ]);
    }

    public function test_missing_previous_reading_is_rejected(): void
    {
        $subscriber = $this->meteredSubscriber();

        unset($subscriber['previous_value']);

        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([$subscriber]);
    }

    public function test_invalid_previous_reading_is_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([
            $this->meteredSubscriber([
                'previous_value' => '1200.55',
            ]),
        ]);
    }

    public function test_missing_meter_number_is_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([
            $this->meteredSubscriber([
                'meter_number' => null,
            ]),
        ]);
    }

    public function test_invalid_subscriber_structure_is_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->prepare([
            'This is not a subscriber array',
        ]);
    }
}