<?php

namespace App\Livewire;

use App\Models\AuditLog;
use App\Models\BillingPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class TariffForm extends Component
{
    public ?int $periodId = null;

    public string $period = '';

    public string $kwhPrice = '';

    public string $lbpRate = '';

    public array $rates = [];

    public bool $locked = false;

    public bool $saved = false;

    public function mount(): void
    {
        $open = BillingPeriod::open()->with('tariffRates')->first();

        if ($open) {
            $this->fill([
                'periodId' => $open->id,
                'period' => $open->period,
                'kwhPrice' => $open->kwh_price,
                'lbpRate' => $open->lbp_rate ?? '',
            ]);
            $this->rates = $this->ratesOf($open);

            return;
        }

        // No open period: prepare the next month, pre-filled from the last one.
        $last = BillingPeriod::with('tariffRates')->orderByDesc('period')->first();

        $this->period = $last
            ? date('Y-m', strtotime($last->period.'-01 +1 month'))
            : date('Y-m');
        $this->kwhPrice = $last?->kwh_price ?? '';
        $this->lbpRate = $last?->lbp_rate ?? '';
        $this->rates = $last ? $this->ratesOf($last) : [
            ['amperage' => '5', 'metered_fixed_fee' => '', 'fixed_flat_amount' => ''],
            ['amperage' => '10', 'metered_fixed_fee' => '', 'fixed_flat_amount' => ''],
        ];
    }

    protected function rules(): array
    {
        $money = ['required', 'regex:/^\d{1,10}(\.\d{1,2})?$/'];

        return [
            'period' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'kwhPrice' => ['required', 'regex:/^\d{1,8}(\.\d{1,4})?$/', 'gt:0'],
            'lbpRate' => ['nullable', 'regex:/^\d{1,10}(\.\d{1,2})?$/'],
            'rates' => ['required', 'array', 'min:1'],
            'rates.*.amperage' => ['required', 'integer', 'min:1', 'max:1000', 'distinct'],
            'rates.*.metered_fixed_fee' => $money,
            'rates.*.fixed_flat_amount' => $money,
        ];
    }

    protected function messages(): array
    {
        return [
            'period.regex' => 'Use the format YYYY-MM, for example 2026-12.',
            'kwhPrice.regex' => 'Enter a price like 0.4000 (up to 4 decimals).',
            'kwhPrice.gt' => 'The price must be greater than 0.',
            '*.regex' => 'Enter a valid amount, for example 5.00.',
            'rates.*.amperage.distinct' => 'Each amperage can appear only once.',
        ];
    }

    protected function validationAttributes(): array
    {
        return ['kwhPrice' => 'kWh price', 'lbpRate' => 'LBP rate'];
    }

    public function addRate(): void
    {
        $this->rates[] = ['amperage' => '', 'metered_fixed_fee' => '', 'fixed_flat_amount' => ''];
    }

    public function removeRate(int $index): void
    {
        if (count($this->rates) > 1) {
            unset($this->rates[$index]);
            $this->rates = array_values($this->rates);
        }
    }

    public function save(): void
    {
        $this->saved = false;
        $this->validate();

        DB::transaction(function () {
            $period = $this->periodId
                ? BillingPeriod::whereKey($this->periodId)->lockForUpdate()->firstOrFail()
                : null;

            if ($period && ! $period->isOpen()) {
                throw ValidationException::withMessages(['period' => 'This period is already billed and cannot be changed.']);
            }

            $old = $period ? $this->snapshot($period) : null;

            $values = [
                'kwh_price' => $this->kwhPrice,
                'lbp_rate' => $this->lbpRate === '' ? null : $this->lbpRate,
            ];

            if ($period) {
                $period->update($values);
            } else {
                if (BillingPeriod::open()->exists()) {
                    throw ValidationException::withMessages(['period' => 'Another period is still open. Bill it first.']);
                }
                $last = BillingPeriod::max('period');
                if ($last && $this->period <= $last) {
                    throw ValidationException::withMessages(['period' => "The month must be after {$last}."]);
                }
                $period = BillingPeriod::create(['period' => $this->period, ...$values]);
            }

            $keep = [];
            foreach ($this->rates as $rate) {
                $period->tariffRates()->updateOrCreate(
                    ['amperage' => (int) $rate['amperage']],
                    ['metered_fixed_fee' => $rate['metered_fixed_fee'], 'fixed_flat_amount' => $rate['fixed_flat_amount']]
                );
                $keep[] = (int) $rate['amperage'];
            }
            $period->tariffRates()->whereNotIn('amperage', $keep)->delete();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'tariff.updated',
                'auditable_type' => BillingPeriod::class,
                'auditable_id' => $period->id,
                'old_values' => $old,
                'new_values' => $this->snapshot($period->fresh('tariffRates')),
            ]);

            $this->periodId = $period->id;
        });

        $this->saved = true;
    }

    private function ratesOf(BillingPeriod $period): array
    {
        return $period->tariffRates->sortBy('amperage')->map(fn ($r) => [
            'amperage' => (string) $r->amperage,
            'metered_fixed_fee' => $r->metered_fixed_fee,
            'fixed_flat_amount' => $r->fixed_flat_amount,
        ])->values()->all();
    }

    private function snapshot(BillingPeriod $period): array
    {
        return [
            'period' => $period->period,
            'kwh_price' => $period->kwh_price,
            'lbp_rate' => $period->lbp_rate,
            'rates' => $period->tariffRates->sortBy('amperage')->map->only('amperage', 'metered_fixed_fee', 'fixed_flat_amount')->values()->all(),
        ];
    }

    public function render()
    {
        return view('livewire.tariff-form')->title('Tariff');
    }
}
