<?php

namespace App\Services;

use InvalidArgumentException;

class ReadingService
{
    /**
     * hon mncheck l reading w mn7seb l consumption, bala DB save.
     */
    public function previewReading(
        int|float|string $previousValue,
        int|float|string $currentValue,
        ?string $note = null
    ): array {
        $previousTenths = $this->toTenths($previousValue);
        $currentTenths = $this->toTenths($currentValue);

        $isLower = $currentTenths < $previousTenths;

        $cleanNote = trim($note ?? '');

        if ($isLower && $cleanNote === '') {
            throw new InvalidArgumentException(
                'An explanation is required when the current reading is lower than the previous reading.'
            );
        }

        $consumptionTenths = max(
            $currentTenths - $previousTenths,
            0
        );

        return [
            'previous_value' => $this->formatTenths(
                $previousTenths
            ),
            'current_value' => $this->formatTenths(
                $currentTenths
            ),
            'consumption_kwh' => $this->formatTenths(
                $consumptionTenths
            ),
            'is_flagged' => $isLower,
            'note' => $cleanNote !== '' ? $cleanNote : null,
        ];
    }

    /**
     * mn7awwel l meter value la tenths (1200.5 -> 12005) la ma ykoun fi rounding errors.
     */
    private function toTenths(
        int|float|string $value
    ): int {
        $raw = (string) $value;

        if (!preg_match(
            '/^\d{1,7}(?:\.\d)?$/D',
            $raw
        )) {
            throw new InvalidArgumentException(
                'Meter readings must be between 0 and 9999999.9 with at most one decimal place.'
            );
        }

        $parts = explode('.', $raw, 2);

        $whole = (int) $parts[0];

        $decimal = isset($parts[1])
            ? (int) $parts[1]
            : 0;

        return ($whole * 10) + $decimal;
    }

    /**
     * mnraje3 tenths la decimal (12005 -> 1200.5).
     */
    private function formatTenths(int $value): string
    {
        $whole = intdiv($value, 10);
        $decimal = $value % 10;

        return $whole . '.' . $decimal;
    }
}