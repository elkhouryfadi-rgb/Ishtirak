<div class="page">
    {{-- Page header --}}
    <div class="pagehead">
        <div>
            <span class="eyebrow">Register</span>
            <h1>Subscribers</h1>
            <p class="muted">Everyone who gets power from the generator, and how they are billed.</p>
        </div>
        {{-- Only one yellow button per screen: while the form is open, the yellow one is Save. --}}
        <button type="button" class="btn {{ $showForm ? '' : 'primary' }}" wire:click="create">+ Add subscriber</button>
    </div>

    @if ($notice)
        <div class="banner ok" role="status">{{ $notice }}</div>
    @endif

    {{-- Numbers --}}
    <div class="kpis">
        <div class="kpi"><span class="eyebrow">Active subscribers</span><span class="v">{{ $totals['active'] }}</span></div>
        <div class="kpi"><span class="eyebrow">Metered</span><span class="v">{{ $totals['metered'] }}</span></div>
        <div class="kpi"><span class="eyebrow">Fixed amperage</span><span class="v">{{ $totals['fixed'] }}</span></div>
        <div class="kpi"><span class="eyebrow">Routes</span><span class="v">{{ $totals['routes'] }}</span></div>
    </div>

    {{-- Filters --}}
    <div class="filters">
        <input type="search" class="grow" placeholder="Search name, building, phone or meter number"
               aria-label="Search subscribers" wire:model.live.debounce.300ms="search">
        <select aria-label="Route" wire:model.live="routeFilter">
            <option value="">All routes</option>
            @foreach ($routes as $route)
                <option value="{{ $route->id }}">{{ $route->name }}</option>
            @endforeach
        </select>
        <select aria-label="Billing type" wire:model.live="typeFilter">
            <option value="">All billing types</option>
            <option value="metered">Metered</option>
            <option value="fixed">Fixed amperage</option>
        </select>
        <select aria-label="Status" wire:model.live="statusFilter">
            <option value="active">Active</option>
            <option value="ended">Ended</option>
            <option value="all">Active and ended</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="tbl">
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
                        @if ($s->trashed()) <span class="chip neu">Ended</span> @endif
                        <div class="muted small mono">{{ $s->phone ?: 'No phone' }}</div>
                    </td>
                    <td>{{ $s->building }}@if ($s->unit), {{ $s->unit }}@endif</td>
                    <td>{{ $s->route?->name ?? '-' }}</td>
                    <td>
                        @if ($s->isMetered())
                            <span class="chip info">Metered</span>
                        @else
                            <span class="chip neu">Fixed</span>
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
                            <button type="button" class="btn sm" wire:click="restore({{ $s->id }})">Restore</button>
                        @else
                            <button type="button" class="btn sm" wire:click="edit({{ $s->id }})">Edit</button>
                            <button type="button" class="btn sm ghost"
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
                <button type="button" class="btn sm" wire:click="previousPage" @disabled($subscribers->onFirstPage())>Previous</button>
                <button type="button" class="btn sm" wire:click="nextPage" @disabled(! $subscribers->hasMorePages())>Next</button>
            </span>
        </div>
    @endif

    {{-- Add / edit form --}}
    @if ($showForm)
        <div class="scrim" wire:click.self="closeForm">
            <form class="modal" wire:submit="save" role="dialog" aria-modal="true" aria-labelledby="subscriber-form-title">
                <div class="modal-head">
                    <div>
                        <span class="eyebrow">{{ $editingId ? 'Edit' : 'New' }}</span>
                        <h2 id="subscriber-form-title">{{ $editingId ? 'Edit subscriber' : 'Add subscriber' }}</h2>
                    </div>
                    <button type="button" class="btn sm ghost" wire:click="closeForm">Close</button>
                </div>

                @if ($routes->isEmpty())
                    <div class="banner info">There are no routes yet. A subscriber must belong to a route, so add a route first.</div>
                @endif

                <div class="form">
                    <label class="f span-2">
                        <span>Full name</span>
                        <input type="text" class="@error('full_name') is-invalid @enderror" wire:model="full_name" autocomplete="off">
                        @error('full_name') <span class="err">{{ $message }}</span> @enderror
                    </label>

                    <label class="f">
                        <span>Building</span>
                        <input type="text" class="@error('building') is-invalid @enderror" wire:model="building">
                        @error('building') <span class="err">{{ $message }}</span> @enderror
                    </label>

                    <label class="f">
                        <span>Unit (optional)</span>
                        <input type="text" class="@error('unit') is-invalid @enderror" wire:model="unit">
                        @error('unit') <span class="err">{{ $message }}</span> @enderror
                    </label>

                    <label class="f">
                        <span>Phone (optional)</span>
                        <input type="tel" class="mono @error('phone') is-invalid @enderror" wire:model="phone" placeholder="70 123 456">
                        @error('phone') <span class="err">{{ $message }}</span> @enderror
                    </label>

                    <label class="f">
                        <span>Route</span>
                        <select class="@error('route_id') is-invalid @enderror" wire:model="route_id">
                            <option value="">Choose a route</option>
                            @foreach ($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->name }}</option>
                            @endforeach
                        </select>
                        @error('route_id') <span class="err">{{ $message }}</span> @enderror
                    </label>

                    <label class="f">
                        <span>Billing type</span>
                        <select wire:model.live="billing_type">
                            <option value="metered">Metered (pays by kWh used)</option>
                            <option value="fixed">Fixed amperage (flat monthly amount)</option>
                        </select>
                        @error('billing_type') <span class="err">{{ $message }}</span> @enderror
                    </label>

                    <label class="f">
                        <span>Amperage (A)</span>
                        <input type="text" inputmode="numeric" class="mono @error('amperage') is-invalid @enderror" wire:model="amperage" placeholder="10">
                        @error('amperage') <span class="err">{{ $message }}</span> @enderror
                    </label>

                    @if ($billing_type === 'metered')
                        <label class="f">
                            <span>Meter number</span>
                            <input type="text" class="mono @error('meter_number') is-invalid @enderror" wire:model="meter_number" placeholder="M-001234">
                            @error('meter_number') <span class="err">{{ $message }}</span> @enderror
                        </label>

                        <label class="f">
                            <span>Starting reading (kWh)</span>
                            <input type="text" inputmode="decimal" class="mono @error('initial_reading') is-invalid @enderror" wire:model="initial_reading" placeholder="0.0">
                            @error('initial_reading') <span class="err">{{ $message }}</span> @enderror
                        </label>
                    @else
                        <div class="banner info span-2">Fixed-amperage subscribers have no meter, so no meter number or starting reading is needed.</div>
                    @endif
                </div>

                <div class="modal-foot">
                    <button type="button" class="btn" wire:click="closeForm">Cancel</button>
                    <button type="submit" class="btn primary">{{ $editingId ? 'Save changes' : 'Add subscriber' }}</button>
                </div>
            </form>
        </div>
    @endif
</div>
