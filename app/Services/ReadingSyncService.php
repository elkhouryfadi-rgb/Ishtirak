<?php

namespace App\Services;

use InvalidArgumentException;

class ReadingSyncService
{
    /**
     * mncheck iza l period maftou7a; l data byejina men l DB.
     * nafs l UUID retry lezim nchecko abel ma nrefod billed period.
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
     * hon mn2arrer iza l reading new, duplicate aw conflict.
     * l existing records byejouna men l backend; hon ma fi DB changes.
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
     * nafs l UUID ma lezim yghayyer reading already saved.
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
     * mn2aren bel tenths: 1320 w 1320.0 nafs l value.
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