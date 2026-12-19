<?php

namespace App\Services;

use InvalidArgumentException;

class ReaderRouteService
{
    /**
     * hon mnratteb data l route lal offline.
     * l access check byesir abel; hon ma mn2arreb 3al DB.
     */
    public function prepareRoute(
        int $routeId,
        string $routeName,
        string $period,
        array $subscribers
    ): array {
        if ($routeId < 1 || trim($routeName) === '') {
            throw new InvalidArgumentException(
                'A valid reading route is required.'
            );
        }

        if (
            !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $period)
        ) {
            throw new InvalidArgumentException(
                'The billing period must use YYYY-MM format.'
            );
        }

        $preparedSubscribers = [];
        $seenIds = [];

        foreach ($subscribers as $subscriber) {
            if (!is_array($subscriber)) {
                throw new InvalidArgumentException(
                    'Subscriber data must be an array.'
                );
            }

            // fixed billing ma byefout bel readings

            if (
                ($subscriber['billing_type'] ?? null) !== 'metered'
            ) {
                continue;
            }

            $id = $subscriber['id'] ?? null;
            $name = trim((string) ($subscriber['full_name'] ?? ''));
            $building = trim((string) ($subscriber['building'] ?? ''));
            $meter = trim((string) ($subscriber['meter_number'] ?? ''));

            if (
                !is_int($id) ||
                $id < 1 ||
                $name === '' ||
                $building === '' ||
                $meter === ''
            ) {
                throw new InvalidArgumentException(
                    'A metered subscriber has missing or invalid information.'
                );
            }

            if (isset($seenIds[$id])) {
                throw new InvalidArgumentException(
                    'Duplicate subscriber IDs were found in the route.'
                );
            }

            $seenIds[$id] = true;

            if (!array_key_exists('previous_value', $subscriber)) {
                throw new InvalidArgumentException(
                    'The previous meter reading is required.'
                );
            }

            $previous = $this->formatMeterValue(
                $subscriber['previous_value']
            );

            $preparedSubscribers[] = [
                'id' => $id,
                'name' => $name,
                'building' => $building,
                'meter' => $meter,
                'previous' => $previous,
            ];
        }

        return [
            'route' => [
                'id' => $routeId,
                'name' => trim($routeName),
            ],
            'period' => $period,
            'subscribers' => $preparedSubscribers,
            'total' => count($preparedSubscribers),
        ];
    }

    /**
     * mnzabbet l meter value 3a ra2em wa7ad ba3d l decimal.
     * previous_value byejina men l backend.
     */
    private function formatMeterValue(
        int|float|string $value
    ): string {
        $raw = (string) $value;

        if (!preg_match('/^\d{1,7}(?:\.\d)?$/D', $raw)) {
            throw new InvalidArgumentException(
                'Invalid previous meter reading.'
            );
        }

        $parts = explode('.', $raw, 2);

        $whole = (int) $parts[0];
        $decimal = isset($parts[1])
            ? (int) $parts[1]
            : 0;

        return $whole . '.' . $decimal;
    }
}