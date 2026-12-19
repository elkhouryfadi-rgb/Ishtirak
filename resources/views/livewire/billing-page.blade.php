@php
    $statusBadge = [
        'paid' => ['success', 'Paid'],
        'partially_paid' => ['warning', 'Partially paid'],
        'unpaid' => ['danger', 'Unpaid'],
        'carried_over' => ['neutral', 'Carried over'],
    ];
    $linkClass = 'btn sm';
@endphp

<div class="page">
    <div class="pagehead">
        <div>
            <span class="eyebrow">{{ $open ? $open->period . ' cycle' : 'Billing' }}</span>
            <h1>Billing</h1>
        </div>
    </div>

    @if ($notice)
        <x-ui.banner variant="success">{{ $notice }}</x-ui.banner>
    @endif

    @if ($summary)
        <x-ui.banner variant="success">
            {{ $summary['bills_created'] }} bills generated for {{ $summary['period'] }}.
            Total billed: <b class="mono">{{ $summary['total_billed'] }} {{ $summary['currency'] }}</b>.
            @if ($summary['skipped_missing_reading'])
                {{ $summary['skipped_missing_reading'] }} subscriber(s) skipped (no reading).
            @endif
        </x-ui.banner>
    @endif

    @if ($error)
        <x-ui.banner variant="danger">{{ $error }}</x-ui.banner>
    @endif

    @if ($open)
        <div class="kpis">
            @foreach ([
                ['Subscribers', $preview['subscribers'], $preview['metered'] . ' metered'],
                ['Readings in', $preview['readings_in'] . '/' . $preview['metered'], 'this cycle'],
                ['Flagged readings', $preview['flagged'], 'review before billing'],
                ['Price per kWh', $open->kwh_price, $open->currency],
            ] as [$label, $value, $hint])
                <div class="kpi">
                    <span class="eyebrow">{{ $label }}</span>
                    <span class="v">{{ $value }}</span>
                    <span class="muted small">{{ $hint }}</span>
                </div>
            @endforeach
        </div>

        <x-ui.card>
            <div class="card-h">
                <h2>Bill run for {{ $open->period }}</h2>
                <x-ui.badge>Not generated</x-ui.badge>
            </div>

            @if ($preview['missing_tariff'])
                <x-ui.banner variant="danger">
                    <b>Can't run yet.</b> No rate is set for {{ implode('A, ', $preview['missing_tariff']) }}A.
                    <a href="{{ route('tariff') }}">Open the tariff</a>.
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
            <a href="{{ route('tariff') }}">Set the tariff</a> to start the next month.
        </x-ui.banner>
    @endif

    @if ($billed)
        <x-ui.card>
            <div class="card-h">
                <h2>Bills for {{ $billed->period }}</h2>
                <x-ui.badge variant="success">{{ $periodTotal }} bills</x-ui.badge>
            </div>

            <div class="row">
                <span class="eyebrow">Print</span>
                <a href="{{ route('bills.period-pdf', $billed) }}" target="_blank" class="{{ $linkClass }}">All bills</a>
                @foreach ($routes as $route)
                    <a href="{{ route('bills.period-pdf', [$billed, 'route' => $route->id]) }}" target="_blank" class="{{ $linkClass }}">{{ $route->name }}</a>
                @endforeach
            </div>

            @if ($adjusting)
                <div class="panel">
                    <div class="card-h">
                        <h3>Adjust {{ $adjusting->number() }} &middot; {{ $adjusting->subscriber->full_name }}</h3>
                        <span class="mono muted small">Current total {{ $adjusting->total_due }}</span>
                    </div>
                    <p class="muted small">
                        Issued bills can't be edited. An adjustment adds a visible line to the bill and an entry in the audit log.
                        Use a minus sign for a credit.
                    </p>

                    @if ($adjustError)
                        <x-ui.banner variant="danger">{{ $adjustError }}</x-ui.banner>
                    @endif

                    <div class="form three">
                        <label class="f">
                            Amount
                            <input wire:model="adjustAmount" inputmode="decimal" placeholder="-5.00" class="mono">
                        </label>
                        <label class="f span-2">
                            Reason
                            <input wire:model="adjustReason" maxlength="255" placeholder="Generator outage, 2 days">
                        </label>
                    </div>

                    <div class="row">
                        <x-ui.button size="sm" wire:click="saveAdjust">Save adjustment</x-ui.button>
                        <x-ui.button size="sm" variant="ghost" wire:click="cancelAdjust">Cancel</x-ui.button>
                    </div>
                </div>
            @endif

            <div class="filters">
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search subscriber name"
                       aria-label="Search subscriber">
                <select wire:model.live="status" aria-label="Filter by status">
                    <option value="all">All statuses</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="partially_paid">Partially paid</option>
                    <option value="paid">Paid</option>
                    <option value="carried_over">Carried over</option>
                </select>
            </div>

            <div class="tbl">
                <table>
                    <thead>
                        <tr>
                            <th>Bill</th>
                            <th>Subscriber</th>
                            <th class="num">Usage</th>
                            <th class="num">Carried</th>
                            <th class="num">Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bills as $bill)
                            @php [$variant, $label] = $statusBadge[$bill->status]; @endphp
                            <tr wire:key="bill-{{ $bill->id }}">
                                <td class="mono small">{{ $bill->number() }}</td>
                                <td><b>{{ $bill->subscriber->full_name }}</b></td>
                                <td class="num">{{ $bill->billing_type === 'fixed' ? $bill->amperage . 'A fixed' : $bill->consumption_kwh . ' kWh' }}</td>
                                <td class="num">{{ $bill->carried_balance }}</td>
                                <td class="num">
                                    <b>{{ $bill->total_due }}</b>
                                    @if (! \Brick\Math\BigDecimal::of($bill->adjustment_total)->isZero())
                                        <div class="sub" style="color:var(--warn)">adj. {{ $bill->adjustment_total }}</div>
                                    @endif
                                </td>
                                <td><x-ui.badge :variant="$variant">{{ $label }}</x-ui.badge></td>
                                <td class="actions">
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
                <p class="muted">No bills match your search.</p>
            @else
                <div class="pager">
                    <span class="muted small">
                        Showing {{ ($page - 1) * $perPage + 1 }}-{{ min($page * $perPage, $matching) }} of {{ $matching }} bills
                    </span>
                    <span class="pager-buttons">
                        <x-ui.button size="sm" wire:click="previousPage" :disabled="$page <= 1">Previous</x-ui.button>
                        <span class="mono muted small">Page {{ $page }} / {{ $lastPage }}</span>
                        <x-ui.button size="sm" wire:click="nextPage" :disabled="$page >= $lastPage">Next</x-ui.button>
                    </span>
                </div>
            @endif
        </x-ui.card>
    @endif
</div>
