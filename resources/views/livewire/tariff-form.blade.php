<div class="flex flex-col gap-5">
    <div class="flex flex-col gap-1">
        <span class="text-xs font-semibold uppercase tracking-widest text-muted">Settings</span>
        <h1 class="font-display text-2xl font-bold">Tariff</h1>
    </div>

    @if ($saved)
        <x-ui.banner variant="success">Tariff saved for {{ $period }}.</x-ui.banner>
    @endif

    <form wire:submit="save" class="flex flex-col gap-5">
        <x-ui.card>
            <p class="text-sm text-muted">
                Set once a month after checking the diesel cost. These values apply to every bill in the run.
                Once bills are generated, the period is locked.
            </p>

            <div class="grid gap-4 sm:grid-cols-3">
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-muted">
                    Billing month
                    <input wire:model="period" @disabled($periodId) placeholder="2026-12"
                           class="num rounded-btn border border-line bg-canvas px-3 py-2 text-sm font-medium text-navy disabled:opacity-60">
                    @error('period') <span class="font-medium text-danger">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5 text-xs font-semibold text-muted">
                    Price per kWh (USD)
                    <input wire:model="kwhPrice" inputmode="decimal" placeholder="0.4000"
                           class="num rounded-btn border border-line bg-canvas px-3 py-2 text-sm font-medium text-navy">
                    @error('kwhPrice') <span class="font-medium text-danger">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5 text-xs font-semibold text-muted">
                    USD → LBP display rate
                    <input wire:model="lbpRate" inputmode="decimal" placeholder="89500"
                           class="num rounded-btn border border-line bg-canvas px-3 py-2 text-sm font-medium text-navy">
                    @error('lbpRate') <span class="font-medium text-danger">{{ $message }}</span> @enderror
                </label>
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-lg font-semibold">Rates per amperage</h2>
                <x-ui.button size="sm" wire:click="addRate">+ Add amperage</x-ui.button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <th class="pb-2 pr-3">Amperage</th>
                            <th class="pb-2 pr-3">Monthly fee, metered (USD)</th>
                            <th class="pb-2 pr-3">Flat amount, fixed plan (USD)</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rates as $i => $rate)
                            <tr wire:key="rate-{{ $i }}" class="align-top">
                                <td class="py-1.5 pr-3">
                                    <input wire:model="rates.{{ $i }}.amperage" inputmode="numeric" aria-label="Amperage"
                                           class="num w-24 rounded-btn border border-line bg-canvas px-3 py-2">
                                    @error("rates.$i.amperage") <div class="mt-1 text-xs font-medium text-danger">{{ $message }}</div> @enderror
                                </td>
                                <td class="py-1.5 pr-3">
                                    <input wire:model="rates.{{ $i }}.metered_fixed_fee" inputmode="decimal" aria-label="Metered fee"
                                           class="num w-40 rounded-btn border border-line bg-canvas px-3 py-2">
                                    @error("rates.$i.metered_fixed_fee") <div class="mt-1 text-xs font-medium text-danger">{{ $message }}</div> @enderror
                                </td>
                                <td class="py-1.5 pr-3">
                                    <input wire:model="rates.{{ $i }}.fixed_flat_amount" inputmode="decimal" aria-label="Flat amount"
                                           class="num w-40 rounded-btn border border-line bg-canvas px-3 py-2">
                                    @error("rates.$i.fixed_flat_amount") <div class="mt-1 text-xs font-medium text-danger">{{ $message }}</div> @enderror
                                </td>
                                <td class="py-1.5 text-right">
                                    @if (count($rates) > 1)
                                        <x-ui.button size="sm" variant="ghost" wire:click="removeRate({{ $i }})">Remove</x-ui.button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @error('rates') <span class="text-sm font-medium text-danger">{{ $message }}</span> @enderror
        </x-ui.card>

        <div>
            <x-ui.button variant="primary" type="submit" wire:loading.attr="disabled">Save tariff</x-ui.button>
        </div>
    </form>
</div>