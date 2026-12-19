<div class="page">
    <div class="pagehead">
        <div>
            <span class="eyebrow">Settings</span>
            <h1>Tariff</h1>
        </div>
    </div>

    @if ($saved)
        <x-ui.banner variant="success">Tariff saved for {{ $period }}.</x-ui.banner>
    @endif

    <form wire:submit="save" class="page">
        <x-ui.card>
            <p class="muted small">
                Set once a month after checking the diesel cost. These values apply to every bill in the run.
                Once bills are generated, the period is locked.
            </p>

            <div class="form three">
                <label class="f">
                    Billing month
                    <input wire:model="period" @disabled($periodId) placeholder="2026-12" class="mono">
                    @error('period') <span class="err">{{ $message }}</span> @enderror
                </label>

                <label class="f">
                    Price per kWh (USD)
                    <input wire:model="kwhPrice" inputmode="decimal" placeholder="0.4000" class="mono">
                    @error('kwhPrice') <span class="err">{{ $message }}</span> @enderror
                </label>

                <label class="f">
                    USD → LBP display rate
                    <input wire:model="lbpRate" inputmode="decimal" placeholder="89500" class="mono">
                    @error('lbpRate') <span class="err">{{ $message }}</span> @enderror
                </label>
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="card-h">
                <h2>Rates per amperage</h2>
                <x-ui.button size="sm" wire:click="addRate">+ Add amperage</x-ui.button>
            </div>

            <div class="tbl">
                <table>
                    <thead>
                        <tr>
                            <th>Amperage</th>
                            <th>Monthly fee, metered (USD)</th>
                            <th>Flat amount, fixed plan (USD)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rates as $i => $rate)
                            <tr wire:key="rate-{{ $i }}" style="vertical-align:top">
                                <td>
                                    <input wire:model="rates.{{ $i }}.amperage" inputmode="numeric" aria-label="Amperage"
                                           class="mono in-sm">
                                    @error("rates.$i.amperage") <div class="err">{{ $message }}</div> @enderror
                                </td>
                                <td>
                                    <input wire:model="rates.{{ $i }}.metered_fixed_fee" inputmode="decimal" aria-label="Metered fee"
                                           class="mono in-md">
                                    @error("rates.$i.metered_fixed_fee") <div class="err">{{ $message }}</div> @enderror
                                </td>
                                <td>
                                    <input wire:model="rates.{{ $i }}.fixed_flat_amount" inputmode="decimal" aria-label="Flat amount"
                                           class="mono in-md">
                                    @error("rates.$i.fixed_flat_amount") <div class="err">{{ $message }}</div> @enderror
                                </td>
                                <td class="actions">
                                    @if (count($rates) > 1)
                                        <x-ui.button size="sm" variant="ghost" wire:click="removeRate({{ $i }})">Remove</x-ui.button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @error('rates') <span class="err">{{ $message }}</span> @enderror
        </x-ui.card>

        <div>
            <x-ui.button variant="primary" type="submit" wire:loading.attr="disabled">Save tariff</x-ui.button>
        </div>
    </form>
</div>
