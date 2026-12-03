@php
    $statusBadge = [
        'paid' => ['success', 'Paid'],
        'partially_paid' => ['warning', 'Partially paid'],
        'unpaid' => ['danger', 'Unpaid'],
        'carried_over' => ['neutral', 'Carried over'],
    ];
    $linkClass = 'inline-flex items-center rounded-btn border border-line bg-card px-3 py-1.5 text-xs font-semibold text-navy hover:border-muted';
@endphp

<div class="flex flex-col gap-5">
    <div class="flex flex-col gap-1">
        <span class="text-xs font-semibold uppercase tracking-widest text-muted">
            {{ $open ? $open->period . ' cycle' : 'Billing' }}
        </span>
        <h1 class="font-display text-2xl font-bold">Billing</h1>
    </div>

    @if ($notice)
        <x-ui.banner variant="success">{{ $notice }}</x-ui.banner>
    @endif

    @if ($summary)
        <x-ui.banner variant="success">
            {{ $summary['bills_created'] }} bills generated for {{ $summary['period'] }}.
            Total billed: <span class="num font-bold">{{ $summary['total_billed'] }} {{ $summary['currency'] }}</span>.
            @if ($summary['skipped_missing_reading'])
                {{ $summary['skipped_missing_reading'] }} subscriber(s) skipped (no reading).
            @endif
        </x-ui.banner>
    @endif

    @if ($error)
        <x-ui.banner variant="danger">{{ $error }}</x-ui.banner>
    @endif

    @if ($open)
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Subscribers', $preview['subscribers'], $preview['metered'] . ' metered'],
                ['Readings in', $preview['readings_in'] . '/' . $preview['metered'], 'this cycle'],
                ['Flagged readings', $preview['flagged'], 'review before billing'],
                ['Price per kWh', $open->kwh_price, $open->currency],
            ] as [$label, $value, $hint])
                <div class="flex flex-col gap-1 rounded-card border border-line bg-card px-4 py-3.5">
                    <span class="text-xs font-semibold uppercase tracking-widest text-muted">{{ $label }}</span>
                    <span class="num text-2xl font-bold">{{ $value }}</span>
                    <span class="text-xs text-muted">{{ $hint }}</span>
                </div>
            @endforeach
        </div>

        <x-ui.card>
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-lg font-semibold">Bill run for {{ $open->period }}</h2>
                <x-ui.badge>Not generated</x-ui.badge>
            </div>

            @if ($preview['missing_tariff'])
                <x-ui.banner variant="danger">
                    <b>Can't run yet.</b> No rate is set for {{ implode('A, ', $preview['missing_tariff']) }}A.
                    <a href="{{ route('tariff') }}" class="underline">Open the tariff</a>.
                </x-ui.banner>
            @elseif ($preview['missing_readings'])
                <x-ui.banner variant="warning">
                    <b>{{ count($preview['missing_readings']) }} metered subscriber(s) have no reading:</b>
                    {{ implode(', ', array_slice($preview['missing_readings'], 0, 10)) }}{{ count($preview['missing_readings']) > 10 ? ' and ' . (count($preview['missing_readings']) - 10) . ' more' : '' }}.
                    If you continue they get no bill this month; their next reading will include this month's consumption.
                </x-ui.banner>
            @else
                <x-ui.banner variant="success">All readings are in. Once generated, bills and readings are locked.</x-ui.banner>
            @endif

            @if ($preview['flagged'])
                <x-ui.banner variant="info">
                    {{ $preview['flagged'] }} reading(s) are flagged (lower than last month, or unusually high). Check them before billing.
                </x-ui.banner>
            @endif

            <div>
                @if ($preview['missing_tariff'])
                    <x-ui.button variant="primary" disabled>Generate bills</x-ui.button>
                @elseif ($preview['missing_readings'])
                    <x-ui.button variant="primary" wire:click="generate(true)" wire:loading.attr="disabled"
                                 wire:confirm="Generate {{ $preview['billable'] }} bills and skip {{ count($preview['missing_readings']) }} subscriber(s) without a reading? This cannot be undone.">
                        Generate {{ $preview['billable'] }} bills, skip {{ count($preview['missing_readings']) }}
                    </x-ui.button>
                @else
                    <x-ui.button variant="primary" wire:click="generate(false)" wire:loading.attr="disabled"
                                 wire:confirm="Generate {{ $preview['billable'] }} bills for {{ $open->period }}? This cannot be undone.">
                        Generate {{ $preview['billable'] }} bills
                    </x-ui.button>
                @endif
            </div>
        </x-ui.card>
    @elseif (! $summary)
        <x-ui.banner variant="info">
            No billing period is open.
            <a href="{{ route('tariff') }}" class="underline">Set the tariff</a> to start the next month.
        </x-ui.banner>
    @endif

    @if ($billed)
        <x-ui.card>
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-lg font-semibold">Bills for {{ $billed->period }}</h2>
                <x-ui.badge variant="success">{{ $periodTotal }} bills</x-ui.badge>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-muted">Print</span>
                <a href="{{ route('bills.period-pdf', $billed) }}" target="_blank" class="{{ $linkClass }}">All bills</a>
                @foreach ($routes as $route)
                    <a href="{{ route('bills.period-pdf', [$billed, 'route' => $route->id]) }}" target="_blank" class="{{ $linkClass }}">{{ $route->name }}</a>
                @endforeach
            </div>

            @if ($adjusting)
                <div class="flex flex-col gap-3 rounded-btn border border-line bg-canvas p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="font-display text-sm font-semibold">Adjust {{ $adjusting->number() }} &middot; {{ $adjusting->subscriber->full_name }}</h3>
                        <span class="num text-xs text-muted">Current total {{ $adjusting->total_due }}</span>
                    </div>
                    <p class="text-xs text-muted">
                        Issued bills can't be edited. An adjustment adds a visible line to the bill and an entry in the audit log.
                        Use a minus sign for a credit.
                    </p>

                    @if ($adjustError)
                        <x-ui.banner variant="danger">{{ $adjustError }}</x-ui.banner>
                    @endif

                    <div class="grid gap-3 sm:grid-cols-3">
                        <label class="flex flex-col gap-1.5 text-xs font-semibold text-muted">
                            Amount
                            <input wire:model="adjustAmount" inputmode="decimal" placeholder="-5.00"
                                   class="num rounded-btn border border-line bg-card px-3 py-2 text-sm font-medium text-navy">
                        </label>
                        <label class="flex flex-col gap-1.5 text-xs font-semibold text-muted sm:col-span-2">
                            Reason
                            <input wire:model="adjustReason" maxlength="255" placeholder="Generator outage, 2 days"
                                   class="rounded-btn border border-line bg-card px-3 py-2 text-sm font-medium text-navy">
                        </label>
                    </div>

                    <div class="flex gap-2">
                        <x-ui.button size="sm" wire:click="saveAdjust">Save adjustment</x-ui.button>
                        <x-ui.button size="sm" variant="ghost" wire:click="cancelAdjust">Cancel</x-ui.button>
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-2">
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search subscriber name"
                       aria-label="Search subscriber"
                       class="min-w-56 flex-1 rounded-btn border border-line bg-canvas px-3 py-2 text-sm text-navy">
                <select wire:model.live="status" aria-label="Filter by status"
                        class="rounded-btn border border-line bg-canvas px-3 py-2 text-sm text-navy">
                    <option value="all">All statuses</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="partially_paid">Partially paid</option>
                    <option value="paid">Paid</option>
                    <option value="carried_over">Carried over</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <th class="pb-2 pr-3">Bill</th>
                            <th class="pb-2 pr-3">Subscriber</th>
                            <th class="pb-2 pr-3 text-right">Usage</th>
                            <th class="pb-2 pr-3 text-right">Carried</th>
                            <th class="pb-2 pr-3 text-right">Total</th>
                            <th class="pb-2 pr-3">Status</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bills as $bill)
                            @php [$variant, $label] = $statusBadge[$bill->status]; @endphp
                            <tr wire:key="bill-{{ $bill->id }}" class="border-t border-line">
                                <td class="num py-2.5 pr-3 text-xs">{{ $bill->number() }}</td>
                                <td class="py-2.5 pr-3 font-medium">{{ $bill->subscriber->full_name }}</td>
                                <td class="num py-2.5 pr-3 text-right">{{ $bill->billing_type === 'fixed' ? $bill->amperage . 'A fixed' : $bill->consumption_kwh . ' kWh' }}</td>
                                <td class="num py-2.5 pr-3 text-right">{{ $bill->carried_balance }}</td>
                                <td class="num py-2.5 pr-3 text-right font-bold">
                                    {{ $bill->total_due }}
                                    @if (! \Brick\Math\BigDecimal::of($bill->adjustment_total)->isZero())
                                        <div class="text-xs font-normal text-warning">adj. {{ $bill->adjustment_total }}</div>
                                    @endif
                                </td>
                                <td class="py-2.5 pr-3"><x-ui.badge :variant="$variant">{{ $label }}</x-ui.badge></td>
                                <td class="whitespace-nowrap py-2.5 text-right">
                                    <a href="{{ route('bills.pdf', $bill) }}" target="_blank" class="{{ $linkClass }}">View PDF</a>
                                    @if (in_array($bill->status, ['unpaid', 'partially_paid']))
                                        <x-ui.button size="sm" variant="ghost" wire:click="openAdjust({{ $bill->id }})">Adjust</x-ui.button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($matching === 0)
                <p class="text-sm text-muted">No bills match your search.</p>
            @else
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-muted">
                        Showing {{ ($page - 1) * $perPage + 1 }}-{{ min($page * $perPage, $matching) }} of {{ $matching }} bills
                    </p>
                    <div class="flex items-center gap-2">
                        <x-ui.button size="sm" wire:click="previousPage" :disabled="$page <= 1">Previous</x-ui.button>
                        <span class="num text-xs text-muted">Page {{ $page }} / {{ $lastPage }}</span>
                        <x-ui.button size="sm" wire:click="nextPage" :disabled="$page >= $lastPage">Next</x-ui.button>
                    </div>
                </div>
            @endif
        </x-ui.card>
    @endif
</div>