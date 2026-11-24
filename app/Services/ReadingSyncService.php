<?php

namespace App\Services;

use InvalidArgumentException;

class ReadingSyncService
{
    /**
     * Check whether a billing period is available
     * for creating new meter readings.
     *
     * The caller supplies period information retrieved
     * from the database.
     *
     * This method does not query or modify the database.
     *
     * Important:
     * Already-saved UUID retries must be checked before
     * rejecting new readings for a billed period.
     */
    public function classifyBillingPeriod(
        string $requestedPeriod,
        ?array $billingPeriod
    ): array {
        if (!preg_match(
            '/^\d{4}-(0[1-9]|1[0-2])$/D',
            $requestedPeriod
        )) {
            throw new InvalidArgumentException(
                'The billing period must use YYYY-MM format.'
            );
        }

        if ($billingPeriod === null) {
            return [
                'status' => 'rejected',
                'code' => 'PERIOD_NOT_FOUND',
                'message' => 'The requested billing period does not exist.',
            ];
        }

        $id = $billingPeriod['id'] ?? null;
        $period = $billingPeriod['period'] ?? null;
        $status = $billingPeriod['status'] ?? null;

        if (
            !is_scalar($id) ||
            !ctype_digit((string) $id) ||
            (int) $id < 1 ||
            !is_string($period) ||
            !is_string($status)
        ) {
            return [
                'status' => 'rejected',
                'code' => 'PERIOD_INVALID',
                'message' => 'The billing period information is invalid.',
            ];
        }

        if ($period !== $requestedPeriod) {
            return [
                'status' => 'rejected',
                'code' => 'PERIOD_MISMATCH',
                'message' => 'The billing period does not match the requested month.',
            ];
        }

        if ($status === 'billed') {
            return [
                'status' => 'rejected',
                'code' => 'PERIOD_BILLED',
                'message' => 'This billing period is closed to new readings.',
            ];
        }

        if ($status !== 'open') {
            return [
                'status' => 'rejected',
                'code' => 'PERIOD_UNAVAILABLE',
                'message' => 'This billing period is not available for new readings.',
            ];
        }

        return [
            'status' => 'ready',
            'code' => 'PERIOD_OPEN',
            'message' => 'This billing period is open for new readings.',
            'billing_period_id' => (int) $id,
        ];
    }

    /**
     * Decide how the server should handle a reading.
     *
     * This method does not access or modify the database.
     * Later, the backend will supply existing database
     * records before calling this method.
     */
    public function classifyReading(
        array $incoming,
        int $billingPeriodId,
        ?array $existingByUuid,
        ?array $existingForSubscriberPeriod
    ): array {
        if ($billingPeriodId < 1) {
            throw new InvalidArgumentException(
                'A valid billing period is required.'
            );
        }

        if (
            !isset(
                $incoming['client_uuid'],
                $incoming['subscriber_id'],
                $incoming['current_value']
            )
        ) {
            throw new InvalidArgumentException(
                'The reading is missing required fields.'
            );
        }

        if ($existingByUuid !== null) {
            if (
                $this->matchesExistingReading(
                    $incoming,
                    $billingPeriodId,
                    $existingByUuid
                )
            ) {
                return [
                    'status' => 'duplicate',
                    'code' => 'ALREADY_RECEIVED',
                    'message' => 'This reading already exists on the server.',
                ];
            }

            return [
                'status' => 'conflict',
                'code' => 'UUID_PAYLOAD_MISMATCH',
                'message' => 'This reading UUID belongs to different saved data.',
            ];
        }

        if ($existingForSubscriberPeriod !== null) {
            return [
                'status' => 'conflict',
                'code' => 'SUBSCRIBER_PERIOD_CONFLICT',
                'message' => 'This subscriber already has a reading for this billing period.',
            ];
        }

        return [
            'status' => 'ready',
            'code' => 'READY_TO_CREATE',
            'message' => 'No existing reading was found.',
        ];
    }

    /**
     * Confirm that a retried UUID refers to the same reading.
     *
     * Reusing an existing UUID with different reading values
     * must never silently overwrite server data.
     */
    private function matchesExistingReading(
        array $incoming,
        int $billingPeriodId,
        array $existing
    ): bool {
        if (
            !isset(
                $existing['client_uuid'],
                $existing['subscriber_id'],
                $existing['billing_period_id'],
                $existing['current_value']
            )
        ) {
            return false;
        }

        return
            strtolower((string) $incoming['client_uuid'])
                === strtolower((string) $existing['client_uuid'])

            && (int) $incoming['subscriber_id']
                === (int) $existing['subscriber_id']

            && $billingPeriodId
                === (int) $existing['billing_period_id']

            && $this->toTenths($incoming['current_value'])
                === $this->toTenths($existing['current_value'])

            && $this->cleanNote($incoming['note'] ?? null)
                === $this->cleanNote($existing['note'] ?? null);
    }

    /**
     * Compare meter values as integer tenths.
     *
     * 1320 and 1320.0 should be considered equal.
     */
    private function toTenths(
        int|float|string $value
    ): int {
        $raw = (string) $value;

        if (!preg_match('/^\d{1,7}(?:\.\d)?$/D', $raw)) {
            throw new InvalidArgumentException(
                'Invalid meter value.'
            );
        }

        $parts = explode('.', $raw, 2);

        $whole = (int) $parts[0];
        $decimal = isset($parts[1])
            ? (int) $parts[1]
            : 0;

        return ($whole * 10) + $decimal;
    }

    private function cleanNote(?string $note): ?string
    {
        $cleaned = trim($note ?? '');

        return $cleaned === '' ? null : $cleaned;
    }
}