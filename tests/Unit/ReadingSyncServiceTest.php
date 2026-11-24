<?php

namespace Tests\Unit;

use App\Services\ReadingSyncService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ReadingSyncServiceTest extends TestCase
{
    private ReadingSyncService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ReadingSyncService();
    }

    private function incomingReading(array $changes = []): array
    {
        return array_merge([
            'client_uuid' => '123e4567-e89b-42d3-a456-426614174000',
            'subscriber_id' => 1,
            'current_value' => '1320.0',
            'note' => null,
        ], $changes);
    }

    private function existingReading(array $changes = []): array
    {
        return array_merge([
            'client_uuid' => '123e4567-e89b-42d3-a456-426614174000',
            'subscriber_id' => 1,
            'billing_period_id' => 5,
            'current_value' => '1320.0',
            'note' => null,
        ], $changes);
    }

    private function billingPeriod(array $changes = []): array
    {
        return array_merge([
            'id' => 5,
            'period' => '2026-11',
            'status' => 'open',
        ], $changes);
    }

    // ---------------------------------------------------------
    // EXISTING TESTS: READING DUPLICATES AND CONFLICTS
    // ---------------------------------------------------------

    public function test_new_reading_is_ready_to_create(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading(),
            5,
            null,
            null
        );

        $this->assertSame('ready', $result['status']);
        $this->assertSame('READY_TO_CREATE', $result['code']);
    }

    public function test_identical_retry_is_recognized_as_duplicate(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading(),
            5,
            $this->existingReading(),
            null
        );

        $this->assertSame('duplicate', $result['status']);
        $this->assertSame('ALREADY_RECEIVED', $result['code']);
    }

    public function test_same_uuid_with_different_value_is_conflict(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading([
                'current_value' => '1400.0',
            ]),
            5,
            $this->existingReading(),
            null
        );

        $this->assertSame('conflict', $result['status']);
        $this->assertSame(
            'UUID_PAYLOAD_MISMATCH',
            $result['code']
        );
    }

    public function test_same_uuid_with_different_subscriber_is_conflict(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading([
                'subscriber_id' => 2,
            ]),
            5,
            $this->existingReading(),
            null
        );

        $this->assertSame(
            'UUID_PAYLOAD_MISMATCH',
            $result['code']
        );
    }

    public function test_same_uuid_with_different_period_is_conflict(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading(),
            6,
            $this->existingReading(),
            null
        );

        $this->assertSame('conflict', $result['status']);
        $this->assertSame(
            'UUID_PAYLOAD_MISMATCH',
            $result['code']
        );
    }

    public function test_different_uuid_for_same_subscriber_and_period_is_conflict(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading([
                'client_uuid' => '123e4567-e89b-42d3-a456-426614174001',
            ]),
            5,
            null,
            $this->existingReading()
        );

        $this->assertSame('conflict', $result['status']);
        $this->assertSame(
            'SUBSCRIBER_PERIOD_CONFLICT',
            $result['code']
        );
    }

    public function test_equivalent_decimal_formats_are_duplicates(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading([
                'current_value' => 1320,
            ]),
            5,
            $this->existingReading([
                'current_value' => '1320.0',
            ]),
            null
        );

        $this->assertSame('duplicate', $result['status']);
    }

    public function test_matching_notes_are_compared_after_trimming(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading([
                'note' => ' Meter was replaced ',
            ]),
            5,
            $this->existingReading([
                'note' => 'Meter was replaced',
            ]),
            null
        );

        $this->assertSame('duplicate', $result['status']);
    }

    public function test_changed_note_with_same_uuid_is_conflict(): void
    {
        $result = $this->service->classifyReading(
            $this->incomingReading([
                'note' => 'Different explanation',
            ]),
            5,
            $this->existingReading([
                'note' => 'Meter was replaced',
            ]),
            null
        );

        $this->assertSame('conflict', $result['status']);
        $this->assertSame(
            'UUID_PAYLOAD_MISMATCH',
            $result['code']
        );
    }

    public function test_invalid_billing_period_is_rejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->classifyReading(
            $this->incomingReading(),
            0,
            null,
            null
        );
    }

    public function test_missing_required_field_is_rejected(): void
    {
        $reading = $this->incomingReading();

        unset($reading['subscriber_id']);

        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->classifyReading(
            $reading,
            5,
            null,
            null
        );
    }

    public function test_retried_uuid_is_checked_before_subscriber_conflict(): void
    {
        $existing = $this->existingReading();

        $result = $this->service->classifyReading(
            $this->incomingReading(),
            5,
            $existing,
            $existing
        );

        $this->assertSame('duplicate', $result['status']);
        $this->assertSame('ALREADY_RECEIVED', $result['code']);
    }

    // ---------------------------------------------------------
    // NEW TESTS: BILLING PERIOD PROTECTION
    // ---------------------------------------------------------

    public function test_open_billing_period_is_ready(): void
    {
        $result = $this->service->classifyBillingPeriod(
            '2026-11',
            $this->billingPeriod()
        );

        $this->assertSame('ready', $result['status']);
        $this->assertSame('PERIOD_OPEN', $result['code']);
        $this->assertSame(5, $result['billing_period_id']);
    }

    public function test_billed_period_rejects_new_readings(): void
    {
        $result = $this->service->classifyBillingPeriod(
            '2026-11',
            $this->billingPeriod([
                'status' => 'billed',
            ])
        );

        $this->assertSame('rejected', $result['status']);
        $this->assertSame('PERIOD_BILLED', $result['code']);
    }

    public function test_missing_billing_period_is_rejected(): void
    {
        $result = $this->service->classifyBillingPeriod(
            '2026-11',
            null
        );

        $this->assertSame('rejected', $result['status']);
        $this->assertSame('PERIOD_NOT_FOUND', $result['code']);
    }

    public function test_mismatched_billing_month_is_rejected(): void
    {
        $result = $this->service->classifyBillingPeriod(
            '2026-11',
            $this->billingPeriod([
                'period' => '2026-12',
            ])
        );

        $this->assertSame('rejected', $result['status']);
        $this->assertSame('PERIOD_MISMATCH', $result['code']);
    }

    public function test_invalid_billing_period_record_is_rejected(): void
    {
        $result = $this->service->classifyBillingPeriod(
            '2026-11',
            $this->billingPeriod([
                'id' => 0,
            ])
        );

        $this->assertSame('rejected', $result['status']);
        $this->assertSame('PERIOD_INVALID', $result['code']);
    }

    public function test_unknown_billing_period_status_is_rejected(): void
    {
        $result = $this->service->classifyBillingPeriod(
            '2026-11',
            $this->billingPeriod([
                'status' => 'unknown',
            ])
        );

        $this->assertSame('rejected', $result['status']);
        $this->assertSame('PERIOD_UNAVAILABLE', $result['code']);
    }

    public function test_invalid_requested_billing_month_throws_exception(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->classifyBillingPeriod(
            '2026-13',
            $this->billingPeriod()
        );
    }

    public function test_numeric_string_billing_period_id_is_accepted(): void
    {
        $result = $this->service->classifyBillingPeriod(
            '2026-11',
            $this->billingPeriod([
                'id' => '5',
            ])
        );

        $this->assertSame('ready', $result['status']);
        $this->assertSame(5, $result['billing_period_id']);
    }
}