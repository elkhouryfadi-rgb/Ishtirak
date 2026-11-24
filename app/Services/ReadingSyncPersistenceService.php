<?php

namespace App\Services;

use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ReadingSyncPersistenceService
{
    public function __construct(
        private readonly ReaderAccessService $accessService,
        private readonly ReadingSyncService $syncService,
        private readonly ReadingService $readingService
    ) {
    }

    /**
     * Synchronize a validated batch of offline readings.
     *
     * Each reading is processed independently using syncOne().
     * One rejected reading does not prevent other readings
     * from being accepted.
     *
     * The caller must verify:
     * - The reader is authenticated and has the Reader role.
     * - The request has passed SyncReadingsRequest validation.
     *
     * Do not mark the entire batch as synchronized on the phone.
     * The phone must inspect each individual result.
     */
    public function syncBatch(
        int $readerId,
        string $period,
        array $readings
    ): array {
        $total = count($readings);

        if ($total < 1 || $total > 50) {
            throw new InvalidArgumentException(
                'A synchronization batch must contain between 1 and 50 readings.'
            );
        }

        $results = [];

        $created = 0;
        $duplicates = 0;
        $rejected = 0;

        foreach ($readings as $reading) {
            $result = $this->syncOne(
                $readerId,
                $period,
                $reading
            );

            $results[] = $result;

            if ($result['status'] === 'created') {
                $created++;
            } elseif ($result['status'] === 'duplicate') {
                $duplicates++;
            } else {
                $rejected++;
            }
        }

        $accepted = $created + $duplicates;

        if ($rejected === 0) {
            $status = 'completed';
        } elseif ($accepted > 0) {
            $status = 'partial';
        } else {
            $status = 'rejected';
        }

        return [
            'status' => $status,
            'total' => $total,
            'created' => $created,
            'duplicates' => $duplicates,
            'rejected' => $rejected,
            'results' => $results,
        ];
    }

    /**
     * Synchronize one validated offline reading.
     *
     * The reader ID must come from Laravel authentication,
     * never from the phone's request body.
     *
     * Reader-role authentication must be enforced by the
     * controller before this method is called.
     */
    public function syncOne(
        int $readerId,
        string $period,
        array $reading
    ): array {
        $uuid = $reading['client_uuid'] ?? null;

        if ($readerId < 1) {
            return $this->rejected(
                'READER_ACCESS_DENIED',
                $uuid
            );
        }

        if (!preg_match(
            '/^\d{4}-(0[1-9]|1[0-2])$/D',
            $period
        )) {
            return $this->rejected(
                'INVALID_PERIOD',
                $uuid
            );
        }

        try {
            return DB::transaction(function () use (
                $readerId,
                $period,
                $reading,
                $uuid
            ): array {
                $subscriber = DB::table('subscribers')
                    ->where('id', $reading['subscriber_id'] ?? 0)
                    ->lockForUpdate()
                    ->first();

                $route = $subscriber
                    ? DB::table('reading_routes')
                        ->where('id', $subscriber->route_id)
                        ->lockForUpdate()
                        ->first()
                    : null;

                // Check trusted database records.
                $access = $this->accessService->checkReadingAccess(
                    $readerId,
                    $route ? (array) $route : null,
                    $subscriber ? (array) $subscriber : null
                );

                if (!$access['allowed']) {
                    return $this->rejected(
                        'READER_ACCESS_DENIED',
                        $uuid
                    );
                }

                $billingPeriod = DB::table('billing_periods')
                    ->where('period', $period)
                    ->lockForUpdate()
                    ->first();

                $periodDecision = $this->syncService
                    ->classifyBillingPeriod(
                        $period,
                        $billingPeriod
                            ? (array) $billingPeriod
                            : null
                    );

                if ($billingPeriod === null) {
                    return $this->rejected(
                        $periodDecision['code'],
                        $uuid
                    );
                }

                // Check the UUID first, including for billed periods.
                // This allows an identical successful reading to be
                // recognized if the phone lost its acknowledgement.
                $existingByUuid = DB::table('readings')
                    ->where('client_uuid', $uuid)
                    ->first();

                if (
                    $existingByUuid !== null &&
                    (int) $existingByUuid->reader_id !== $readerId
                ) {
                    return $this->rejected(
                        'UUID_PAYLOAD_MISMATCH',
                        $uuid
                    );
                }

                $existingForPeriod = DB::table('readings')
                    ->where('subscriber_id', $subscriber->id)
                    ->where('billing_period_id', $billingPeriod->id)
                    ->first();

                $classification = $this->syncService
                    ->classifyReading(
                        $reading,
                        (int) $billingPeriod->id,
                        $existingByUuid
                            ? (array) $existingByUuid
                            : null,
                        $existingForPeriod
                            ? (array) $existingForPeriod
                            : null
                    );

                if ($classification['status'] === 'duplicate') {
                    return [
                        'client_uuid' => $uuid,
                        'status' => 'duplicate',
                        'code' => 'ALREADY_RECEIVED',
                    ];
                }

                if ($classification['status'] === 'conflict') {
                    return $this->rejected(
                        $classification['code'],
                        $uuid
                    );
                }

                // New readings cannot enter a billed period.
                if ($periodDecision['status'] !== 'ready') {
                    return $this->rejected(
                        $periodDecision['code'],
                        $uuid
                    );
                }

                // Determine the previous meter value from the
                // latest earlier billing period, not the phone.
                $previous = DB::table('readings')
                    ->join(
                        'billing_periods',
                        'readings.billing_period_id',
                        '=',
                        'billing_periods.id'
                    )
                    ->where(
                        'readings.subscriber_id',
                        $subscriber->id
                    )
                    ->where(
                        'billing_periods.period',
                        '<',
                        $period
                    )
                    ->orderByDesc('billing_periods.period')
                    ->orderByDesc('readings.id')
                    ->value('readings.current_value');

                if ($previous === null) {
                    $previous = $subscriber->initial_reading;
                }

                try {
                    $calculated = $this->readingService
                        ->previewReading(
                            (string) $previous,
                            $reading['current_value'],
                            $reading['note'] ?? null
                        );
                } catch (InvalidArgumentException $exception) {
                    return $this->rejected(
                        'INVALID_METER_READING',
                        $uuid
                    );
                }

                $now = now();

                DB::table('readings')->insert([
                    'client_uuid' => $uuid,
                    'subscriber_id' => $subscriber->id,
                    'billing_period_id' => $billingPeriod->id,
                    'reader_id' => $readerId,
                    'previous_value' => $calculated['previous_value'],
                    'current_value' => $calculated['current_value'],
                    'consumption_kwh' => $calculated['consumption_kwh'],
                    'is_flagged' => $calculated['is_flagged'],
                    'note' => $calculated['note'],
                    'recorded_at' => Carbon::parse(
                        $reading['recorded_at']
                    )->utc()->format('Y-m-d H:i:s'),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                return [
                    'client_uuid' => $uuid,
                    'status' => 'created',
                    'code' => 'READING_SAVED',
                ];
            });
        } catch (QueryException $exception) {
            // If another request inserted the same reading
            // concurrently, do not report a false success.
            // The phone should retry and let the UUID check
            // determine whether it is a duplicate.
            if (in_array(
                (string) $exception->getCode(),
                ['23000', '23505'],
                true
            )) {
                return [
                    'client_uuid' => $uuid,
                    'status' => 'rejected',
                    'code' => 'CONCURRENT_WRITE_RETRY',
                    'retryable' => true,
                ];
            }

            throw $exception;
        }
    }

    private function rejected(
        string $code,
        mixed $uuid
    ): array {
        return [
            'client_uuid' => $uuid,
            'status' => 'rejected',
            'code' => $code,
        ];
    }
}