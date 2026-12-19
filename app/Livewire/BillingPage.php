<?php

namespace App\Livewire;

use App\Exceptions\BillingException;
use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\ReadingRoute;
use App\Services\Billing\BillAdjustmentService;
use App\Services\Billing\BillingService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class BillingPage extends Component
{
    private const PER_PAGE = 50;

    public ?array $summary = null;

    public ?string $error = null;

    public ?string $notice = null;

    public ?int $adjustBillId = null;

    public string $adjustAmount = '';

    public string $adjustReason = '';

    public ?string $adjustError = null;

    public string $search = '';

    public string $status = 'all';

    public int $billPage = 1;

    public function updatedSearch(): void
    {
        $this->billPage = 1;
    }

    public function updatedStatus(): void
    {
        $this->billPage = 1;
    }

    public function previousPage(): void
    {
        $this->billPage = max(1, $this->billPage - 1);
    }

    public function nextPage(): void
    {
        $this->billPage++;
    }

    public function generate(bool $confirmMissing = false): void
    {
        $this->reset('summary', 'error', 'notice');

        $period = BillingPeriod::open()->first();
        if (! $period) {
            $this->error = 'There is no open period. Set the tariff first.';

            return;
        }

        try {
            $this->summary = app(BillingService::class)->generate($period, auth()->user(), $confirmMissing);
            $this->billPage = 1;
        } catch (BillingException $e) {
            $this->error = $e->getMessage();
        } catch (\Throwable $e) {
            report($e);
            $this->error = 'Bill generation failed. No bills were created. Please try again.';
        }
    }

    public function openAdjust(int $billId): void
    {
        $this->reset('adjustAmount', 'adjustReason', 'adjustError', 'notice');
        $this->adjustBillId = $billId;
    }

    public function cancelAdjust(): void
    {
        $this->reset('adjustBillId', 'adjustAmount', 'adjustReason', 'adjustError');
    }

    public function saveAdjust(): void
    {
        $this->adjustError = null;
        $bill = Bill::findOrFail($this->adjustBillId);

        try {
            app(BillAdjustmentService::class)->adjust($bill, $this->adjustAmount, $this->adjustReason, auth()->user());
        } catch (BillingException $e) {
            $this->adjustError = $e->getMessage();

            return;
        }

        $this->notice = 'Adjustment saved on '.$bill->number().'.';
        $this->cancelAdjust();
    }

    public function render()
    {
        $open = BillingPeriod::open()->first();
        $billed = BillingPeriod::where('status', 'billed')->orderByDesc('period')->first();

        $bills = collect();
        $matching = 0;
        $periodTotal = 0;
        $page = 1;
        $lastPage = 1;

        if ($billed) {
            $search = trim($this->search);

            $query = Bill::with(['subscriber', 'billingPeriod'])
                ->where('billing_period_id', $billed->id)
                ->when($this->status !== 'all', fn ($q) => $q->where('status', $this->status))
                ->when($search !== '', fn ($q) => $q->whereHas(
                    'subscriber',
                    fn ($s) => $s->withTrashed()->where('full_name', 'like', '%'.$search.'%')
                ))
                ->orderBy('id');

            $periodTotal = Bill::where('billing_period_id', $billed->id)->count();
            $matching = (clone $query)->count();
            $lastPage = max(1, (int) ceil($matching / self::PER_PAGE));
            $page = min(max(1, $this->billPage), $lastPage);
            $bills = $query->forPage($page, self::PER_PAGE)->get();
        }

        return view('livewire.billing-page', [
            'open' => $open,
            'preview' => $open ? app(BillingService::class)->preview($open) : null,
            'billed' => $billed,
            'bills' => $bills,
            'periodTotal' => $periodTotal,
            'matching' => $matching,
            'page' => $page,
            'lastPage' => $lastPage,
            'perPage' => self::PER_PAGE,
            'routes' => ReadingRoute::orderBy('name')->get(),
            'adjusting' => $this->adjustBillId ? Bill::with('subscriber')->find($this->adjustBillId) : null,
        ])->title('Billing');
    }
}
