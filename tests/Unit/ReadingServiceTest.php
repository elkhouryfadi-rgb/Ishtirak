<?php

namespace Tests\Unit;

use App\Services\ReadingService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ReadingServiceTest extends TestCase
{
    private ReadingService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ReadingService();
    }

    public function test_normal_consumption_is_calculated_correctly(): void
    {
        $result = $this->service->previewReading(1200, 1320);

        $this->assertSame('1200.0', $result['previous_value']);
        $this->assertSame('1320.0', $result['current_value']);
        $this->assertSame('120.0', $result['consumption_kwh']);
        $this->assertFalse($result['is_flagged']);
        $this->assertNull($result['note']);
    }

    public function test_decimal_consumption_is_exact(): void
    {
        $result = $this->service->previewReading(
            '1200.1',
            '1200.2'
        );

        $this->assertSame('0.1', $result['consumption_kwh']);
        $this->assertFalse($result['is_flagged']);
    }

    public function test_equal_readings_produce_zero_consumption(): void
    {
        $result = $this->service->previewReading(985, 985);

        $this->assertSame('0.0', $result['consumption_kwh']);
        $this->assertFalse($result['is_flagged']);
    }

    public function test_lower_reading_with_explanation_is_flagged(): void
    {
        $result = $this->service->previewReading(
            985,
            950,
            'Meter was replaced'
        );

        $this->assertSame('0.0', $result['consumption_kwh']);
        $this->assertTrue($result['is_flagged']);
        $this->assertSame('Meter was replaced', $result['note']);
    }

    public function test_lower_reading_without_explanation_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->previewReading(985, 950);
    }

    public function test_whitespace_only_explanation_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->previewReading(985, 950, '   ');
    }

    public function test_explanation_is_trimmed(): void
    {
        $result = $this->service->previewReading(
            985,
            950,
            '  Meter was replaced  '
        );

        $this->assertSame('Meter was replaced', $result['note']);
    }

    public function test_negative_readings_are_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->previewReading(1200, -5);
    }

    public function test_readings_above_maximum_are_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->previewReading(1200, 10000000);
    }

    public function test_more_than_one_decimal_place_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->previewReading(
            '1200.0',
            '1320.55'
        );
    }

    public function test_non_numeric_readings_are_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->previewReading(1200, 'invalid');
    }

    public function test_maximum_valid_reading_is_accepted(): void
    {
        $result = $this->service->previewReading(
            0,
            '9999999.9'
        );

        $this->assertSame(
            '9999999.9',
            $result['consumption_kwh']
        );

        $this->assertFalse($result['is_flagged']);
    }
}