<div>
    {{-- Page header --}}
    <div class="page-head">
        <div>
            <p class="eyebrow">Register</p>
            <h1>Subscribers</h1>
            <p class="muted">Everyone who gets power from the generator, and how they are billed.</p>
        </div>
        {{-- Only one yellow button per screen: while the form is open, the yellow one is Save. --}}
        <button type="button" class="btn {{ $showForm ? '' : 'btn-primary' }}" wire:click="create">+ Add subscriber</button>
    </div>

    @if ($notice)
        <div class="banner banner-ok" role="status">{{ $notice }}</div>
    @endif

    {{-- Numbers --}}
    <div class="kpis">
        <div class="kpi"><span class="eyebrow">Active subscribers</span><span class="kpi-value">{{ $totals['active'] }}</span></div>
        <div class="kpi"><span class="eyebrow">Metered</span><span class="kpi-value">{{ $totals['metered'] }}</span></div>
        <div class="kpi"><span class="eyebrow">Fixed amperage</span><span class="kpi-value">{{ $totals['fixed'] }}</span></div>
        <div class="kpi"><span class="eyebrow">Routes</span><span class="kpi-value">{{ $totals['routes'] }}</span></div>
    </div>

    {{-- Filters --}}
    <div class="filters">
        <input type="search" class="input grow" placeholder="Search name, building, phone or meter number"
               aria-label="Search subscribers" wire:model.live.debounce.300ms="search">
        <select class="input" aria-label="Route" wire:model.live="routeFilter">
            <option value="">All routes</option>
            @foreach ($routes as $route)
                <option value="{{ $route->id }}">{{ $route->name }}</option>
            @endforeach
        </select>
        <select class="input" aria-label="Billing type" wire:model.live="typeFilter">
            <option value="">All billing types</option>
            <option value="metered">Metered</option>
            <option value="fixed">Fixed amperage</option>
        </select>
        <select class="input" aria-label="Status" wire:model.live="statusFilter">
            <option value="active">Active</option>
            <option value="ended">Ended</option>
            <option value="all">Active and ended</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Subscriber</th>
                <th>Location</th>
                <th>Route</th>
                <th>Billing</th>
                <th>Meter</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($subscribers as $s)
                <tr wire:key="sub-{{ $s->id }}">
                    <td class="mono">{{ $s->code }}</td>
                    <td>
                        <a class="link" href="{{ url('/customers/' . $s->id) }}"><strong>{{ $s->full_name }}</strong></a>
                        @if ($s->trashed()) <span class="chip chip-neutral">Ended</span> @endif
                        <div class="muted small mono">{{ $s->phone ?: 'No phone' }}</div>
                    </td>
                    <td>{{ $s->building }}@if ($s->unit), {{ $s->unit }}@endif</td>
                    <td>{{ $s->route?->name ?? '-' }}</td>
                    <td>
                        @if ($s->isMetered())
                            <span class="chip chip-info">Metered</span>
                        @else
                            <span class="chip chip-neutral">Fixed</span>
                        @endif
                        <span class="muted small mono">{{ $s->amperage }}A</span>
                    </td>
                    <td class="mono">
                        @if ($s->isMetered())
                            {{ $s->meter_number }}
                            <div class="muted small">start {{ number_format((float) $s->initial_reading, 1) }}</div>
                        @else
                            <span class="muted">No meter</span>
                        @endif
                    </td>
                    <td class="actions">
                        @if ($s->trashed())
                            <button type="button" class="btn btn-sm" wire:click="restore({{ $s->id }})">Restore</button>
                        @else
                            <button type="button" class="btn btn-sm" wire:click="edit({{ $s->id }})">Edit</button>
                            <button type="button" class="btn btn-sm btn-ghost"
                                    wire:click="endSubscription({{ $s->id }})"
                                    wire:confirm="End this subscription? The subscriber is hidden from active lists, but their history is kept.">End</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">No subscribers match these filters.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($subscribers->total() > 0)
        <div class="pager">
            <span class="muted small">
                Showing {{ $subscribers->firstItem() }}-{{ $subscribers->lastItem() }} of {{ $subscribers->total() }}
            </span>
            <span class="pager-buttons">
                <button type="button" class="btn btn-sm" wire:click="previousPage" @disabled($subscribers->onFirstPage())>Previous</button>
                <button type="button" class="btn btn-sm" wire:click="nextPage" @disabled(! $subscribers->hasMorePages())>Next</button>
            </span>
        </div>
    @endif

    {{-- Add / edit form --}}
    @if ($showForm)
        <div class="scrim" wire:click.self="closeForm">
            <form class="modal" wire:submit="save" role="dialog" aria-modal="true" aria-labelledby="subscriber-form-title">
                <div class="modal-head">
                    <div>
                        <p class="eyebrow">{{ $editingId ? 'Edit' : 'New' }}</p>
                        <h2 id="subscriber-form-title">{{ $editingId ? 'Edit subscriber' : 'Add subscriber' }}</h2>
                    </div>
                    <button type="button" class="btn btn-sm btn-ghost" wire:click="closeForm">Close</button>
                </div>

                @if ($routes->isEmpty())
                    <div class="banner banner-info">There are no routes yet. A subscriber must belong to a route, so add a route first.</div>
                @endif

                <div class="form-grid">
                    <label class="field span-2">
                        <span>Full name</span>
                        <input type="text" class="input @error('full_name') is-invalid @enderror" wire:model="full_name" autocomplete="off">
                        @error('full_name') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    <label class="field">
                        <span>Building</span>
                        <input type="text" class="input @error('building') is-invalid @enderror" wire:model="building">
                        @error('building') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    <label class="field">
                        <span>Unit (optional)</span>
                        <input type="text" class="input @error('unit') is-invalid @enderror" wire:model="unit">
                        @error('unit') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    <label class="field">
                        <span>Phone (optional)</span>
                        <input type="tel" class="input mono @error('phone') is-invalid @enderror" wire:model="phone" placeholder="70 123 456">
                        @error('phone') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    <label class="field">
                        <span>Route</span>
                        <select class="input @error('route_id') is-invalid @enderror" wire:model="route_id">
                            <option value="">Choose a route</option>
                            @foreach ($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->name }}</option>
                            @endforeach
                        </select>
                        @error('route_id') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    <label class="field">
                        <span>Billing type</span>
                        <select class="input" wire:model.live="billing_type">
                            <option value="metered">Metered (pays by kWh used)</option>
                            <option value="fixed">Fixed amperage (flat monthly amount)</option>
                        </select>
                        @error('billing_type') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    <label class="field">
                        <span>Amperage (A)</span>
                        <input type="text" inputmode="numeric" class="input mono @error('amperage') is-invalid @enderror" wire:model="amperage" placeholder="10">
                        @error('amperage') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    @if ($billing_type === 'metered')
                        <label class="field">
                            <span>Meter number</span>
                            <input type="text" class="input mono @error('meter_number') is-invalid @enderror" wire:model="meter_number" placeholder="M-001234">
                            @error('meter_number') <span class="error">{{ $message }}</span> @enderror
                        </label>

                        <label class="field">
                            <span>Starting reading (kWh)</span>
                            <input type="text" inputmode="decimal" class="input mono @error('initial_reading') is-invalid @enderror" wire:model="initial_reading" placeholder="0.0">
                            @error('initial_reading') <span class="error">{{ $message }}</span> @enderror
                        </label>
                    @else
                        <div class="banner banner-info span-2">Fixed-amperage subscribers have no meter, so no meter number or starting reading is needed.</div>
                    @endif
                </div>

                <div class="modal-foot">
                    <button type="button" class="btn" wire:click="closeForm">Cancel</button>
                    <button type="submit" class="btn btn-primary">{{ $editingId ? 'Save changes' : 'Add subscriber' }}</button>
                </div>
            </form>
        </div>
    @endif
</div>
