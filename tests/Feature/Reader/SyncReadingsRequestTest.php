<?php

namespace Tests\Feature\Reader;

use App\Http\Requests\Reader\SyncReadingsRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class SyncReadingsRequestTest extends TestCase
{
    private function validReading(array $changes = []): array
    {
        return array_merge([
            'client_uuid' => '123e4567-e89b-42d3-a456-426614174000',
            'subscriber_id' => 1,
            'current_value' => 1320.0,
            'note' => null,
            'recorded_at' => '2026-11-22T20:00:00Z',
        ], $changes);
    }

    private function validBatch(
        array $readings,
        string $period = '2026-11'
    ): array {
        return [
            'period' => $period,
            'readings' => $readings,
        ];
    }

    private function validateBatch(array $payload)
    {
        $request = new SyncReadingsRequest();

        return Validator::make(
            $payload,
            $request->rules()
        );
    }

    public function test_valid_reading_batch_is_accepted(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading(),
            ])
        );

        $this->assertTrue($validator->passes());
    }

    public function test_missing_billing_period_is_rejected(): void
    {
        $validator = $this->validateBatch([
            'readings' => [
                $this->validReading(),
            ],
        ]);

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has('period')
        );
    }

    public function test_invalid_billing_month_is_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading(),
            ], '2026-13')
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has('period')
        );
    }

    public function test_invalid_billing_period_format_is_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading(),
            ], '2026-1')
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has('period')
        );
    }

    public function test_missing_readings_are_rejected(): void
    {
        $validator = $this->validateBatch([
            'period' => '2026-11',
        ]);

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has('readings')
        );
    }

    public function test_empty_batch_is_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([])
        );

        $this->assertTrue($validator->fails());
    }

    public function test_more_than_50_readings_are_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch(
                array_fill(
                    0,
                    51,
                    $this->validReading()
                )
            )
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has('readings')
        );
    }

    public function test_invalid_uuid_is_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading([
                    'client_uuid' => 'not-a-valid-uuid',
                ]),
            ])
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has(
                'readings.0.client_uuid'
            )
        );
    }

    public function test_negative_meter_reading_is_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading([
                    'current_value' => -5,
                ]),
            ])
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has(
                'readings.0.current_value'
            )
        );
    }

    public function test_meter_reading_above_maximum_is_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading([
                    'current_value' => 10000000,
                ]),
            ])
        );

        $this->assertTrue($validator->fails());
    }

    public function test_more_than_one_decimal_place_is_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading([
                    'current_value' => 1234.56,
                ]),
            ])
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has(
                'readings.0.current_value'
            )
        );
    }

    public function test_missing_subscriber_id_is_rejected(): void
    {
        $reading = $this->validReading();

        unset($reading['subscriber_id']);

        $validator = $this->validateBatch(
            $this->validBatch([$reading])
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has(
                'readings.0.subscriber_id'
            )
        );
    }

    public function test_unexpected_fields_are_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading([
                    'reader_id' => 999,
                ]),
            ])
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has('readings.0')
        );
    }

    public function test_duplicate_uuids_in_one_batch_are_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading(),

                $this->validReading([
                    'subscriber_id' => 2,
                    'current_value' => 1500,
                ]),
            ])
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has(
                'readings.0.client_uuid'
            ) ||
            $validator->errors()->has(
                'readings.1.client_uuid'
            )
        );
    }

    public function test_duplicate_subscribers_in_one_batch_are_rejected(): void
    {
        $validator = $this->validateBatch(
            $this->validBatch([
                $this->validReading(),

                $this->validReading([
                    'client_uuid' => '123e4567-e89b-42d3-a456-426614174001',
                    'current_value' => 1400,
                ]),
            ])
        );

        $this->assertTrue($validator->fails());

        $this->assertTrue(
            $validator->errors()->has(
                'readings.0.subscriber_id'
            ) ||
            $validator->errors()->has(
                'readings.1.subscriber_id'
            )
        );
    }
}