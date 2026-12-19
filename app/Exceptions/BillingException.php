<?php

namespace App\Exceptions;

use RuntimeException;

class BillingException extends RuntimeException
{
    public function __construct(
        public readonly string $errorCode,
        string $message,
        public readonly array $details = [],
    ) {
        parent::__construct($message);
    }

    public static function alreadyBilled(string $period): self
    {
        return new self('PERIOD_ALREADY_BILLED', "Period {$period} has already been billed.");
    }

    /** @param list<int> $amperages */
    public static function missingTariff(array $amperages): self
    {
        return new self('MISSING_TARIFF', 'Set a rate for every amperage in use: '.implode('A, ', $amperages).'A.', $amperages);
    }

    /** @param array<int, string> $subscribers subscriber id => name */
    public static function missingReadings(array $subscribers): self
    {
        return new self('MISSING_READINGS', count($subscribers).' metered subscriber(s) have no reading this month.', $subscribers);
    }
}
