<?php

namespace Tests\Unit;

use App\Services\ReaderAccessService;
use PHPUnit\Framework\TestCase;

class ReaderAccessServiceTest extends TestCase
{
    private ReaderAccessService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ReaderAccessService();
    }

    private function route(array $changes = []): array
    {
        return array_merge([
            'id' => 7,
            'name' => 'Route A',
            'reader_id' => 10,
        ], $changes);
    }

    private function subscriber(array $changes = []): array
    {
        return array_merge([
            'id' => 25,
            'route_id' => 7,
            'billing_type' => 'metered',
            'deleted_at' => null,
        ], $changes);
    }

    private function checkAccess(
        int $userId = 10,
        ?array $route = null,
        ?array $subscriber = null
    ): array {
        return $this->service->checkReadingAccess(
            $userId,
            $route ?? $this->route(),
            $subscriber ?? $this->subscriber()
        );
    }

    public function test_assigned_reader_can_access_metered_subscriber(): void
    {
        $result = $this->checkAccess();

        $this->assertTrue($result['allowed']);

        $this->assertSame(
            'READER_ACCESS_ALLOWED',
            $result['code']
        );
    }

    public function test_numeric_string_database_ids_are_accepted(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route([
                'id' => '7',
                'reader_id' => '10',
            ]),
            $this->subscriber([
                'id' => '25',
                'route_id' => '7',
            ])
        );

        $this->assertTrue($result['allowed']);
    }

    public function test_reader_cannot_access_another_readers_route(): void
    {
        $result = $this->checkAccess(
            99
        );

        $this->assertFalse($result['allowed']);

        $this->assertSame(
            'READER_ACCESS_DENIED',
            $result['code']
        );
    }

    public function test_subscriber_from_another_route_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route(),
            $this->subscriber([
                'route_id' => 8,
            ])
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_missing_route_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            null,
            $this->subscriber()
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_missing_subscriber_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route(),
            null
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_unassigned_route_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route([
                'reader_id' => null,
            ]),
            $this->subscriber()
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_fixed_billing_subscriber_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route(),
            $this->subscriber([
                'billing_type' => 'fixed',
            ])
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_soft_deleted_subscriber_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route(),
            $this->subscriber([
                'deleted_at' => '2026-11-20 10:00:00',
            ])
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_missing_deleted_at_field_is_denied(): void
    {
        $subscriber = $this->subscriber();

        unset($subscriber['deleted_at']);

        $result = $this->service->checkReadingAccess(
            10,
            $this->route(),
            $subscriber
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_invalid_authenticated_user_id_is_denied(): void
    {
        $result = $this->checkAccess(
            0
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_malformed_reader_id_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route([
                'reader_id' => '10abc',
            ]),
            $this->subscriber()
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_invalid_subscriber_id_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route(),
            $this->subscriber([
                'id' => 0,
            ])
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_invalid_route_id_is_denied(): void
    {
        $result = $this->service->checkReadingAccess(
            10,
            $this->route([
                'id' => -7,
            ]),
            $this->subscriber()
        );

        $this->assertFalse($result['allowed']);
    }

    public function test_missing_billing_type_is_denied(): void
    {
        $subscriber = $this->subscriber();

        unset($subscriber['billing_type']);

        $result = $this->service->checkReadingAccess(
            10,
            $this->route(),
            $subscriber
        );

        $this->assertFalse($result['allowed']);
    }
}