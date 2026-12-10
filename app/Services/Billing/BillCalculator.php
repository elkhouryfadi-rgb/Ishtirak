<?php

namespace App\Services\Billing;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

/**
 * The ONLY place where bill money is calculated.
 * All amounts are strings (never floats) and rounded half-up to 2 decimals.
 */
class BillCalculator
{
    /**
     * Metered bill: round(consumption x price, 2) + fixed fee + carried balance.
     *
     * @return array{energy_charge: string, fixed_charge: string, carried_balance: string, total_due: string}
     */
    public function metered(string $consumptionKwh, string $kwhPrice, string $fixedFee, string $carried = '0'): array
    {
        $energy = BigDecimal::of($consumptionKwh)
            ->multipliedBy($kwhPrice)
            ->toScale(2, RoundingMode::HalfUp);

        return $this->result($energy, BigDecimal::of($fixedFee), BigDecimal::of($carried));
    }

    /**
     * Fixed-amperage bill: flat amount + carried balance.
     *
     * @return array{energy_charge: string, fixed_charge: string, carried_balance: string, total_due: string}
     */
    public function fixed(string $flatAmount, string $carried = '0'): array
    {
        return $this->result(BigDecimal::zero(), BigDecimal::of($flatAmount), BigDecimal::of($carried));
    }

    private function result(BigDecimal $energy, BigDecimal $fixed, BigDecimal $carried): array
    {
        $energy = $energy->toScale(2, RoundingMode::HalfUp);
        $fixed = $fixed->toScale(2, RoundingMode::HalfUp);
        $carried = $carried->toScale(2, RoundingMode::HalfUp);

        return [
            'energy_charge' => (string) $energy,
            'fixed_charge' => (string) $fixed,
            'carried_balance' => (string) $carried,
            'total_due' => (string) $energy->plus($fixed)->plus($carried),
        ];
    }
}
